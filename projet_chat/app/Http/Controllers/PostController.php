<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    public function index()
    {
        $post=Post::With('author')->WithCount(['likes','comments'])->get();
        return response()->json($post);
    }

    public function poster(Request $request) {
        $user_id = auth()->user()->id;
        $image=$request->file('image');
        $image_Path=null;
        if($image){
            $image_Path='http://localhost:8000/storage/'.$image->store('posts_image','public');
        }
        /*$post=Post::create([
            'user_id'=> $user_id,
            'content'=> $request->content
        ]);*/
        $post=new Post();
        $post->user_id=$user_id;
        $post->content=$request->content;
        $post->image_url=$image_Path;
        $post->save();

        return response()->json([
            'message'=>'post cree avec success',
            'post'=>$post
        ],201);
    }

    public function likes($post_id){
        $user_id = auth()->user()->id;
        Like::create([
            'user_id'=> $user_id,
            'post_id'=> $post_id,
        ]);
        return response()->json([
            'message'=>'post liké avec success',
            'post_id'=>$post_id
        ],201);
    }

    public function comments(Request $request){
        $user_id = auth()->user()->id;
        $comment=Comment::create([
            'user_id'=> $user_id,
            'post_id'=> $request->post_id,
            'content'=> $request->content
        ]);
    }



    public function getComment($post_id){
        $comments=Comment::with('user')->where('post_id',$post_id)->latest()->get();
        return response()->json($comments);
    }

    public function deletePost($post_id){
        $user_id = auth()->user()->id;
        $post=Post::where('id',$post_id)->where('user_id',$user_id)->first();
        if(!$post){
            return response()->json([
                'message'=>' vous n\'êtes pas autorisé à le supprimer'
            ],404);
        }
        $post->delete();
        return response()->json([
            'message'=>'Post supprimé avec succès'
        ]);
    }

    //ce  code permet d'ajoute une barre de recherche pour les posts dans l'application
    public function searchPosts(Request $request){

        //Executer la requete SQL
        $search = $request->query('q');
        $results = DB::select(" SELECT p.*,u.id as user_id,u.name as author_name,u.email as author_email
        FROM posts p
        INNER JOIN users u ON p.user_id = u.id
        WHERE u.name LIKE '%".$search."%' OR u.name LIKE '%".$search."%' ");

        //Formater les résultats en structure JSON similaire
        $formattedPosts = [];
        foreach ($results as $row) {
            $formattedPosts[] = [
                'id' => $row -> id,
                'content' => $row -> content,
                'created_at'=> $row -> created_at,
                'updated_at'=> $row -> updated_at,
                'author' => [
                    'id' => $row -> user_id,
                    'name' => $row -> author_name,
                    'email' => $row -> author_email,
                ]
            ];
        }
        return response()->json($formattedPosts);
    }
}  