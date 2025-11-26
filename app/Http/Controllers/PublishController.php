<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\NearbyBusiness;
use Illuminate\Support\Str;

class PublishController extends Controller
{
    public function index(){
          $posts = Post::latest()->paginate(4);
        return view('posts.index', compact('posts'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'body' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'og_image' => 'nullable|string',
            'schema' => 'nullable|array',
            'lsi_keywords' => 'nullable|array',
            'internal_links' => 'nullable|array',
            'job_id'=>'required|string'
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']) . '-' . Str::random(6);
        }

        $post = Post::create($data);
event(new \App\Events\PostPublished([$post]));
        return response()->json(['success' => true, 'post' => $post], 201);
    }
        public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.show', compact('post'));
    }
    public function nearbyBusinesses(Request $request)
    {
       $data=$request->validate([
            'postal_code' => 'required|string',
            'name' => 'nullable|string',
            'category' => 'required|string',
            'address' => 'nullable|string',
            'phone'=>'nullable|string',
            'website'=>'nullable|string',
            'job_id'=>'required|string',
            'email'=>'nullable|string'
        ]);
        $businesses=NearbyBusiness::create($data);


       
        
        

        return response()->json([
            'success' => true,
            'businesses' => $businesses
        ],201);
    }
     public function getByJobId($job_id)
    {
        $posts = Post::where('job_id', $job_id)->get();

        if($posts->isEmpty()) {
            return response()->json([
                'message' => 'No posts found for this job_id'
            ], 404)
            ->header('Access-Control-Allow-Origin', '*');
        }

        return response()->json($posts)
         ->header('Access-Control-Allow-Origin', '*');
    }
    public function nearbyBusinessesByJobId($job_id){
         $NearbyBusiness = NearbyBusiness::where('job_id', $job_id)->get();

        if($NearbyBusiness->isEmpty()) {
            return response()->json([
                'message' => 'No Business found for this job_id'
            ], 404);
        }

        return response()->json($NearbyBusiness);
    }

}
