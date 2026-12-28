<?php
namespace App\Http\Controllers;

use App\Models\{AcademicEvent, News, Announcement};
use Illuminate\Http\Request;
use Illuminate\Support\Str;

// Satu controller untuk CRUD tiga jenis data, dibedakan oleh {type} di URL
class AdminController extends Controller
{
    private function config(string $type): array
    {
        return match ($type) {
            'academic_events' => [AcademicEvent::class, [
                'title' => ['text', 'required|max:255'],
                'description' => ['textarea', 'nullable'],
                'academic_year' => ['text', 'required|max:20'],
                'semester' => ['select', 'required|in:ganjil,genap,antara'],
                'start_date' => ['date', 'required|date'],
                'end_date' => ['date', 'nullable|date|after_or_equal:start_date'],
            ]],
            'news' => [News::class, [
                'title' => ['text', 'required|max:255'],
                'content' => ['textarea', 'required'],
                'image_url' => ['url', 'nullable|url|max:255'],
                'published_at' => ['date', 'nullable|date'],
            ]],
            'announcements' => [Announcement::class, [
                'title' => ['text', 'required|max:255'],
                'content' => ['textarea', 'required'],
                'published_at' => ['date', 'nullable|date'],
            ]],
            default => abort(404),
        };
    }

    public function index(string $type)
    {
        [$model] = $this->config($type);
        return view('admin.index', ['type' => $type, 'items' => $model::latest('id')->paginate(10)]);
    }

    public function form(string $type, ?int $id = null)
    {
        [$model, $fields] = $this->config($type);
        return view('admin.form', ['type' => $type, 'fields' => $fields, 'item' => $id ? $model::findOrFail($id) : new $model]);
    }

    public function save(Request $request, string $type, ?int $id = null)
    {
        [$model, $fields] = $this->config($type);
        $data = $request->validate(array_map(fn ($f) => $f[1], $fields));
        $item = $id ? $model::findOrFail($id) : new $model(['user_id' => $request->user()->id]);
        if ($type === 'news' && ! $item->exists) $item->slug = Str::slug($data['title']).'-'.Str::lower(Str::random(5));
        $item->fill($data)->save();
        return redirect("/admin/$type")->with('ok', 'Data disimpan.');
    }

    public function destroy(string $type, int $id)
    {
        [$model] = $this->config($type);
        $model::findOrFail($id)->delete();
        return back()->with('ok', 'Data dihapus.');
    }
}
