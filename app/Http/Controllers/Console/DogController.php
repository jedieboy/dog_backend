<?php

namespace App\Http\Controllers\Console;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\UserDog;
use Illuminate\Support\Facades\Auth;

class DogController extends Controller
{
    public function listBreeds()
    {
        $response = Http::get(env('DOG_API_URL') . '/breeds/list/all');
        $breeds = $response->json()['message'] ?? [];

        $dogs = [];

        foreach ($breeds as $breed => $subBreeds) {
            if (empty($subBreeds)) {
                $dogs[] = [
                    'name' => $breed,
                    'caption' => $breed,
                    'image' => null, 
                ];
            } else {
                foreach ($subBreeds as $subBreed) {
                    $dogs[] = [
                        'name' => "{$breed}/{$subBreed}",
                        'caption' => "{$breed} {$subBreed}",
                        'image' => null, 
                    ];
                }
            }
        }

        $userDog = UserDog::all()->groupBy('breed');

        foreach ($dogs as &$dog) {
            $likedBy = $userDog[$dog['name']] ?? collect();
            $dog['liked_by'] = $likedBy                        
            ->map(function ($user) {
                return $user['user_id'] === Auth::id() ? 'You' : $user['user']['name'];
            })
            ->values()
            ->toArray();
            $dog['liked_by_current_user'] = $likedBy->pluck('user_id')->contains(Auth::id());
        }

        return response()->json($dogs);
    }

    public function getDogImage($breed)
    {
        $url = env('DOG_API_URL') . "/breed/{$breed}/images/random";
        $response = Http::get($url);

        return response()->json([
            'name' => $breed,
            'image' => $response->json()['message'] ?? null
        ]);
    }

    public function likeDog(Request $request)
    {
        $request->validate([
            'breed' => 'required|string'
        ]);        
    
        $user = Auth::user();
            
        $userDog = UserDog::firstOrCreate([
            'user_id' => $user->id,
            'breed' => $request->breed,
        ]);
    
        return $this->formatDogResponse($request->breed, $user->id);
    }
    
    public function unlikeDog(Request $request)
    {
        $request->validate([
            'breed' => 'required|string'
        ]);
    
        $user = Auth::user();
            
        UserDog::where('user_id', $user->id)
            ->where('breed', $request->breed)
            ->delete();
    
        return $this->formatDogResponse($request->breed, $user->id);
    }
    
    /**
     * Format response for a dog
     */
    protected function formatDogResponse($breed, $currentUserId)
    {        
        $likes = UserDog::where('breed', $breed)
            ->with('user:id,name') 
            ->get();
    
        $likedBy = $likes->map(function ($like) use ($currentUserId) {
            return $like->user_id === $currentUserId ? "You" : $like->user->name;
        })->toArray();
    
        $likedByCurrentUser = $likes->contains('user_id', $currentUserId);
    
        return response()->json([
            "name" => $breed,
            "liked_by" => $likedBy,
            "liked_by_current_user" => $likedByCurrentUser,
        ]);
    }
    
}
