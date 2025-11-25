<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Redirect;
use Illuminate\Support\Str;

class RedirectController extends Controller
{
    private function getUniqueCode($length = 8) : string {
        
        $code = Str::random($length);
        while( Redirect::where('redirect_code', $code)->count() > 0 ) {
            $code = Str::random($length);
        }

        return $code;
    }
    public function store(Request $request) : RedirectResponse {
        $validated = $request->validate([
            'original_url' => 'required|active_url|max:255|unique:redirects'
        ]);
        
        $redir = new Redirect;
        $redir->original_url = $validated["original_url"];
        $redir->redirect_code = $this->getUniqueCode();
        $redir->save();

        return redirect()->route('list')->with('success', __('URL successfully added!'));
    }

    function go(Redirect $redirect)  : RedirectResponse {
        return redirect()->away($redirect->original_url, 302);
    }
}
