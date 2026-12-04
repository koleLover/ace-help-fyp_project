<?php

namespace App\Http\Controllers;

class JourneyController extends Controller
{
    public function home()
    {
        return view('home', ['roles' => config('ace.roles')]);
    }

    public function roles()
    {
        return view('roles', ['roles' => config('ace.roles')]);
    }

    public function role(string $slug)
    {
        $roles = config('ace.roles');
        $role = collect($roles)->firstWhere('slug', $slug);

        abort_unless($role, 404);

        $general = json_decode(file_get_contents(resource_path('data/general.json')), true);
        $byId = collect($general['topics'])->keyBy('id');

        $popups = collect($role['responsibilities'])->map(function ($item, $i) use ($role, $byId) {
            $t = ! empty($item['topic']) ? $byId->get($item['topic']) : null;
            $row = [
                'id' => 'r'.($i + 1),
                'icon' => $item['icon'],
                'color' => 'blue',
                'title' => $item['title'],
                'tagline' => $role['name'],
                'summary' => $item['description'],
                'link' => $t['link'] ?? $role['guideUrl'],
            ];
            // A written explanation for this card wins; otherwise reuse the matching General Info topic.
            $detail = $item['detail'] ?? null;
            $src = $detail ?: $t;
            if (! empty($detail['summary'])) {
                $row['summary'] = $detail['summary'];
            }
            foreach (['steps', 'points', 'cards', 'chain', 'table', 'tip', 'note'] as $key) {
                if (! empty($src[$key])) {
                    $row[$key] = $src[$key];
                }
            }

            return $row;
        })->all();

        return view('role', ['role' => $role, 'roles' => $roles, 'popups' => $popups, 'popBase' => $general['base']]);
    }

    public function videos()
    {
        return view('videos', json_decode(file_get_contents(resource_path('data/videos.json')), true));
    }

    public function modulesIndex()
    {
        $data = json_decode(file_get_contents(resource_path('data/modules.json')), true);

        return view('modules-index', ['modules' => $data['modules']]);
    }

    public function modules(string $slug)
    {
        $data = json_decode(file_get_contents(resource_path('data/modules.json')), true);
        $module = collect($data['modules'])->firstWhere('slug', $slug);

        abort_unless($module, 404);

        return view('modules', ['module' => $module, 'modules' => $data['modules'], 'base' => $data['base']]);
    }

    public function general()
    {
        $data = json_decode(file_get_contents(resource_path('data/general.json')), true);

        return view('general', ['topics' => $data['topics'], 'base' => $data['base']]);
    }
}
