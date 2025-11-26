<?php

namespace App\Modules\BOK\Http\Controllers;

use App\Modules\BOK\Models\Template;
use App\Modules\BOK\Services\TemplateManagerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TemplateController
{
    public function index(Request $request)
    {
        $this->authorizeSuperAdmin($request);
        $type = $request->query('type');
        $q = Template::query()->orderByDesc('created_at');
        if ($type) $q->where('type', $type);
        $templates = $q->paginate(15)->appends($request->query());
        $types = ['LPJ','TB','SPPT','RAB','OTHER'];
        return view('bok.templates.index', compact('templates','types','type'));
    }

    public function create(Request $request)
    {
        $this->authorizeSuperAdmin($request);
        $types = ['LPJ','TB','SPPT','RAB','OTHER'];
        return view('bok.templates.create', compact('types'));
    }

    public function store(Request $request)
    {
        $this->authorizeSuperAdmin($request);
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'type' => ['required','in:LPJ,TB,SPPT,RAB,OTHER'],
            'version' => ['nullable','integer','min:1'],
            'file' => ['required','file'],
            'activate' => ['nullable','boolean'],
        ]);

        $file = $request->file('file');
        $disk = 'public';
        $dir = 'templates/'.$data['type'];
        $basename = time().'_'.preg_replace('/[^A-Za-z0-9._-]/','_', $file->getClientOriginalName());
        $path = $file->storeAs($dir, $basename, $disk);

        $tpl = Template::create([
            'name' => $data['name'],
            'type' => $data['type'],
            'version' => (int) ($data['version'] ?? 1),
            'disk' => $disk,
            'path' => $path,
            'is_active' => false,
            'meta' => ['original' => $file->getClientOriginalName()],
            'created_by' => $request->user()->id,
        ]);

        if ($request->boolean('activate')) {
            app(TemplateManagerService::class)->activate($tpl);
        }

        return redirect()->route('bok.templates.index')->with('success', 'Template berhasil diunggah.');
    }

    public function activate(Request $request, Template $template)
    {
        $this->authorizeSuperAdmin($request);
        app(TemplateManagerService::class)->activate($template);
        return back()->with('success', 'Template diaktifkan.');
    }

    public function destroy(Request $request, Template $template)
    {
        $this->authorizeSuperAdmin($request);
        // Optional: hapus file fisik
        try { if ($template->disk && $template->path) Storage::disk($template->disk)->delete($template->path); } catch (\Throwable $e) {}
        $template->delete();
        return back()->with('success', 'Template dihapus.');
    }

    public function download(Request $request, Template $template)
    {
        $this->authorizeSuperAdmin($request);
        $disk = $template->disk ?: 'public';
        if (!Storage::disk($disk)->exists($template->path)) {
            return back()->with('error', 'File template tidak ditemukan.');
        }
        return Storage::disk($disk)->download($template->path, $template->name.'_'.$template->version.'.'.pathinfo($template->path, PATHINFO_EXTENSION));
    }

    private function authorizeSuperAdmin(Request $request): void
    {
        $user = $request->user();
        if (!$user || !$user->isSuperAdmin()) abort(403);
    }
}

