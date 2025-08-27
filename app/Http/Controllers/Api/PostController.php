<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\PostRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller {
    protected $posts;

    public function __construct(PostRepositoryInterface $posts) {
        $this->posts = $posts;
    }

    public function index() {
        return response()->json($this->posts->all());
    }

    public function store(Request $request) {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        return response()->json($this->posts->store($data));
    }

    public function show($id) {
        return response()->json($this->posts->find($id));
    }

    public function update(Request $request, $id) {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $post = $this->posts->find($id);

        if ($request->hasFile('image')) {
            if ($post->image && Storage::disk('public')->exists($post->image)) {
                Storage::disk('public')->delete($post->image);
            }
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        return response()->json($this->posts->update($id, $data));
    }

    public function destroy($id) {
        $post = $this->posts->find($id);

        if ($post->image && Storage::disk('public')->exists($post->image)) {
            Storage::disk('public')->delete($post->image);
        }

        $this->posts->delete($id);
        return response()->json(['message' => 'Deleted successfully']);
    }
}
