<?php

namespace App\Http\Controllers\Api\v1\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PreferencesController extends Controller
{
    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'theme'        => 'sometimes|in:light,dark,system',
            'locale'       => 'sometimes|string|max:10',
            'timezone'     => 'sometimes|string|max:64',
            'date_format'  => 'sometimes|string|max:32',
            'notify_email' => 'sometimes|boolean',
            'notify_push'  => 'sometimes|boolean',
        ]);

        $prefs = array_merge($user->preferences ?? [], $data);
        $user->preferences = $prefs;
        $user->save();

        return response()->json(['status' => 'preferences-updated', 'preferences' => $user->preferences]);
    }
}
