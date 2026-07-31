<?php

namespace App\Http\Controllers;

use App\Models\Plat_Param;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;

class LoginController extends Controller
{
    public function index()
    {
        $param = Plat_Param::getPlatParam();


        if (Session::has('backURI')) {
            $backURI = explode('/', Session::get('backURI'))[1];

            return view('pages.signin', compact('backURI'));
        }

        $lock = Session::get('lock');

        if ($lock !== null) {
            $diff = time() - Session::get('lock');

            if ($diff > (int)$param->block_duration) {
              Session::forget('lock');
              Session::forget('count');
              Session::forget('second');
              Session::forget('login_attempts');
              Session::put('status', 'free');
            } else {
              Session::put('lock', time());
            }
        } else {
          Session::put('status', 'free');
        }
        // return Redirect::to(public_path('dossiers/66db249d1562b_RECEIPT_DEM24081600002-1.pdf'));
        return view('pages.signin');
    }

    public function login()
    {
        try{

            DB::beginTransaction();

            $lang = Request::input('lang');
            $param = Plat_Param::getPlatParam();
            $timezone = timezone_name_from_abbr("", Request::input('time') * 60, false);

            config(['app.timezone' => env('APP_TIMEZONE', $timezone)]);
            Session::put('timezone', $timezone);

            if ($lang === 'fr') {
                App::setLocale('fr');
            }
            $validate= $this->validate(request(), [
                'identifiant' => 'required|string',
                'password' => 'required|string',
            ]);

            $attempts = (int)Session::get('login_attempts');
            $lock = Session::get('lock');

            if ($lock !== null) {
                $diff = time() - Session::get('lock');
                if ($diff > (int)$param->block_duration) {
                Session::forget('lock');
                Session::forget('count');
                Session::forget('second');
                Session::forget('login_attempts');
                Session::put('status', 'free');
                } else {
                Session::put('lock', time());
                }
            } else {
            Session::put('status', 'free');
            }

            if($validate){

                $user = User::where('username', Request::input('identifiant'))->first();

                if (!$user ||! Hash::check(Request::input('password'), $user->password)) {
                    return back()->with('danger','Identifiant et mot de passe incorrect');
                }

                // dd($request->all());
                $emp = NULL;
                if($user->login_status=="B"){
                    return back()->with('danger','Votre profil à été bloqué veuillez vous réinscrire');

                }
                if ($user->promotor !== NULL || $user->inscrit !== NULL) {
                    $emp = User::getUserInfos($user->iduser);
                    // dd($emp);
                    foreach ($emp->getAttributes() as $index => $value) {
                        if ($user->created_at !== $user->$index || $user->upated_at !== $user->$index) {
                            $user->$index = $value;
                        }
                    }

                }

                $user->lang = $lang;
                $user->edit = 'null';

                $log_date = date($user->first_login, strtotime('+30 days'));
                $today = date('Y-m-d');

                $new_log_date = new \DateTime($log_date);
                $new_today = new \DateTime($today);

                $interval = $new_log_date->diff($new_today);

                if (((int)$user->login_no === 0 && $user->login_no === null) || $interval->days > 30) {
                    $user->edit = 'Y';
                }
                // Log the user in (e.g., store their ID in a session)
                session()->put('user', $user);
                Session::forget('login_attempts');

                $user->isLogin = 'Y';

                $userInfo = User::find($user->iduser);
                $userInfo->isLogin = 'Y';
                $userInfo->update((array)$userInfo);

                Log::info("{$user->username} " . trans('label.login') . " " . trans('label.at') . " " . getsDateTime(now()));

                if (Request::input('backURL') !== null) {
                    $backURL = explode('?', Request::input('backURL'));
                    if (array_key_exists(1, $backURL)) {
                        $params = explode('&', $backURL[1]);

                        return Redirect::route($backURL[0], [$params[0], $params[1]]);
                    }
                    return Redirect::route('/home');
                }
                return Redirect::route('/home');
            }

                return Redirect::back()->withErrors([
                    'identifiant' => trans('validation.required'),
                    'password' => trans('validation.required')
                ])->withInput(\request(['identifiant', 'password']));
        }catch(Exception $e){
            DB::rollBack();
            return redirect()->back()->with('danger', $e->getMessage());
        }

    }

    public function changeLanguage(string $lang)
    {
        try {
            if (Session::has('user')) {
                $emp = Session::get('user');
                if ($lang === 'eng') {
                    Session::put('locale', 'en');
                    $emp->lang = 'eng';
                    App::setLocale('en');
                    // app()->setLocale('en');
                } elseif ($lang === 'fr') {
                    $emp->lang = 'fr';
                    Session::put('locale', 'fr');
                    App::setLocale('fr');
                    // app()->setLocale('fr');
                }
                Session::save();

                return back()->with('lang', $lang);
            }else{
                if ($lang === 'eng') {
                    Session::put('locale', 'en');
                    App::setLocale('en');
                    // app()->setLocale('en');
                } elseif ($lang === 'fr') {
                    Session::put('locale', 'fr');
                    App::setLocale('fr');
                    // app()->setLocale('fr');
                }
                Session::save();
                return back()->with('lang', $lang);
            }

        } catch (\Exception $ex) {
            dd($ex);
            Log::error($ex->getMessage());
            return Redirect::back()->with('danger', trans('alertDanger.change_language'));
        }
    }

    /**
     * @return RedirectResponse
     */
    public function toHome()
    {
        try {
            return Redirect::route('/home');
        } catch (\Exception $ex) {
            dd($ex);
            Log::error($ex->getMessage());
            return Redirect::back()->with('danger', trans('alertDanger.to_home'));
        }
    }

    /**
     * @return RedirectResponse
     */
    public function logout()
    {
        try {
            $emp = Session::get('user');

            $user = User::find($emp->iduser);

            $user->login_no = ++$user->login_no;
            $user->first_login = getsDate(now());
            $user->isLogin = 'N';

            $user->update((array)$user);

            Session::flush();
            // $sessions = Session::all();
            // foreach($sessions as $index => $session) {
            //     if ($index !== 'device_token') {
            //         Session::forget($index);
            //     }
            // }

            \redirect(URL::previous());

            Log::info("{$user->username} " . trans('label.logout') . " " . trans('label.at') . " " . getsDateTime(now()));
            if (Session::get('danger')) {
                return Redirect::route('/login')->with('danger', Session::get('danger'));
            }
            if (Session::get('warning')) {
                return Redirect::route('/login')->with('warning', Session::get('warning'));
            }
            if (Session::get('success')) {
                return Redirect::route('/login')->with('success', Session::get('success'));
            }
            return Redirect::route('/login');
        } catch (\Exception $ex) {
            Log::error($ex->getMessage());
            return Redirect::back()->with('danger', trans('alertDanger.logout'));
        }
    }

    /**
     * @return RedirectResponse
     */
    public function editLogout()
    {
        try {
            $emp = Session::get('user');

            $user = User::getUser($emp->iduser);
            $user->isLogin = 'N';

            $user->update((array)$user);

            Session::flush();
            // $sessions = Session::all();
            // foreach($sessions as $index => $session) {
            //     if ($index !== 'device_token') {
            //         Session::forget($index);
            //     }
            // }

            \redirect(URL::previous());

            Log::info("{$user->username} " . trans('label.logout') . " " . trans('label.at') . " " . getsDateTime(now()));
            if (Session::get('danger')) {
                return Redirect::route('/')->with('danger', Session::get('danger'));
            }
            if (Session::get('warning')) {
                return Redirect::route('/')->with('warning', Session::get('warning'));
            }
            if (Session::get('success')) {
                return Redirect::route('/')->with('success', Session::get('success'));
            }
            return Redirect::route('/');
        } catch (\Exception $ex) {
            Log::error($ex->getMessage());
            return Redirect::back()->with('danger', trans('alertDanger.edit_logout'));
        }
    }

    /**
     * @return RedirectResponse
     */
    public function changeLogout()
    {
        try {
            $user = User::getUser(Request::input('user'));
            $user->isLogin = 'N';

            $user->update((array)$user);

            Session::flush();
            // $sessions = Session::all();
            // foreach($sessions as $index => $session) {
            //     if ($index !== 'device_token') {
            //         Session::forget($index);
            //     }
            // }

            \redirect(URL::previous());

            Log::info("{$user->username} " . trans('label.logout') . " " . trans('label.at') . " " . getsDateTime(now()));

            return Redirect::route('/');
        } catch (\Exception $ex) {
            dd($ex);
            Log::error($ex->getMessage());
            return Redirect::back()->with('danger', trans('alertDanger.change_logout'));
        }
    }

    /**
     * @return RedirectResponse
     */
    public function checkSession()
    {
        try {
            $emp = User::getUser(Request::input('user'));

            if (Hash::check(Request::input('password'), $emp->password)) {
                return ['success' => trans('alertSuccess.session_reset')];
                // return Redirect::back()->with('success', trans('alertSuccess.session_reset'));
            } else {
                return ['danger' => 'Error'];
                // return Redirect::route('/');
            }
        } catch (\Exception $ex) {
            Log::error($ex->getMessage());
            return ['danger' => trans('alertDanger.session_reset')];
            // return Redirect::back()->with('danger', trans('alertDanger.session_reset'));
        }
    }
}
