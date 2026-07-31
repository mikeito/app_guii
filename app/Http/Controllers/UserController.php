<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Institution;
use App\Models\Network;
use App\Models\Platform;
use App\Models\Priv_Menu;
use App\Models\Privileges;
use App\Models\Region;
use App\Models\SubDiv;
use App\Models\Town;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    public function index()
    {
        $user = Session::get('user');
        $users = User::all();
        foreach($users as $user){
            $privilege= Privileges::find($user->privilege);
            $user->privilege= $privilege->labelfr;
        }

        return view('pages.liste_utilisateurs', compact( 'users'));
    }


    public function store()
    {
        // dd(Request::input());
        DB::beginTransaction();
        try {
            $emp = Session::get('employee');

            $idemployee = Request::input('idemp');
            $iduser = Request::input('idinstitute');
            $empmat = 1;
            $privilege = Privilege::getPrivilege(Request::input('privilege'));

            $employee = null;
            if ($privilege->level === 'N') {
                $employee = Employee::getLast(['network' => Request::input('network'), 'zone' => NULL, 'institution' => NULL, 'branch' => NULL]);
            } elseif ($privilege->level === 'Z') {
                $employee = Employee::getLast(['zone' => Request::input('zone'), 'institution' => NULL, 'branch' => NULL]);
            } elseif ($privilege->level === 'I') {
                $employee = Employee::getLast(['institution' => Request::input('institution'), 'branch' => NULL]);
            } elseif ($privilege->level === 'B') {
                $employee = Employee::getLast(['branch' => Request::input('branch')]);
            } elseif ($privilege->level === 'P') {
                $employee = Platform::getLast();
            }

            $emplo = null;
            $reference = null;
            $profile = null;
            $signature = null;

            if ($idemployee === null) {
                if ($privilege->level !== 'P') {
                    $emplo = new Employee();
                    if ($employee !== null) {
                        $empmat += $employee->empmat;
                    }
                } elseif ($privilege->level === 'P') {
                    $emplo = new Platform();
                    if ($employee !== null) {
                        $empmat += $employee->platmat;
                    }
                }
            } else {
                if ($privilege->level !== 'P') {
                    $emplo = Employee::getEmployee($idemployee);
                    // $empmat = $employee->empmat;
                } else {
                    $emplo = Platform::getPlatform($idemployee);
                    $empmat = $employee->platmat;
                }
            }

            if ($privilege->level !== 'P') {
                $reference = formWriting(now(), (int)Request::input('network'), (int)Request::input('zone'), (int)Request::input('institution'), (int)Request::input('branch'), $empmat);
            } elseif ($privilege->level === 'P') {
                $reference = formSeries($empmat, 1);
            }

            if (Request::hasFile('profile')) {
                $pic = Request::file('profile');
                $profile = $reference . '.' . $pic->getClientOriginalExtension();
                if ($privilege->level !== 'P') {
                    $pic->storePubliclyAs('employees/profiles', $profile, ['visibility' => true]);
                } elseif ($privilege->level === 'P') {
                    $pic->storePubliclyAs('platforms/profiles', $profile, ['visibility' => true]);
                }
            }

            if (Request::hasFile('signature')) {
                $sign = Request::file('signature');
                $signature = $reference . '.' . $sign->getClientOriginalExtension();
                if ($privilege->level !== 'P') {
                    $sign->storePubliclyAs('employees/signatures', $signature, ['visibility' => true]);
                } elseif ($privilege->level === 'P') {
                    $sign->storePubliclyAs('platforms/signatures', $signature, ['visibility' => true]);
                }
            }

            if ($privilege->level !== 'P') {
                $emplo->empmat = $empmat;
            } elseif ($privilege->level === 'P') {
                $emplo->platmat = $empmat;
            }
            $emplo->name = Request::input('name');
            $emplo->surname = ucwords(strtolower(Request::input('surname')));
            $emplo->dob = Request::input('dob');
            $emplo->pob = Request::input('pob');
            $emplo->gender = Request::input('gender');
            $emplo->status = Request::input('status');
            if ($profile !== null) {
                $emplo->pic = $profile;
            }
            if ($signature !== null) {
                $emplo->signature = $signature;
            }
            $emplo->nic_type = Request::input('nic_type');
            $emplo->nic = Request::input('nic');
            $emplo->issuedate = Request::input('issuedate');
            $emplo->issueplace = Request::input('issueplace');
            $emplo->phone1 = Request::input('phone1');
            $emplo->phone2 = Request::input('phone2');
            $emplo->email = Request::input('email');
            $emplo->country = Request::input('country');
            $emplo->regorigin = Request::input('regorigin');
            $emplo->region = Request::input('region');
            $emplo->town = Request::input('town');
            $emplo->division = Request::input('division');
            $emplo->subdivision = Request::input('subdiv');
            $emplo->address = Request::input('address');
            $emplo->quarter = Request::input('quarter');
            $emplo->post = Request::input('post');
            if ($emp->level !== 'P') {
                $emplo->empdate = getsDate(now());
                $emplo->network = $emp->network;
                $emplo->zone = $emp->zone;
                $emplo->institution = $emp->institution;
                $emplo->branch = $emp->branch;
            } elseif ($emp->level === 'P') {
                if ($privilege->level !== 'P') {
                    $emplo->empdate = getsDate(now());
                    $emplo->network = Request::input('network');
                    $emplo->zone = Request::input('zone');
                    $emplo->institution = Request::input('institution');
                    $emplo->branch = Request::input('branch');
                } elseif ($privilege->level === 'P') {
                    $emplo->platdate = getsDate(now());
                }
            }

            if ($idemployee === null) {
                $emplo->save();

                $user = new User();
                $user->username = Request::input('username');
                $user->email = Request::input('email');
                $user->password = Hash::make('user');
                $user->privilege = $privilege->idpriv;
                if(Request::input('view_other_users') === 'Y') {
                    $user->view_other_users = Request::input('view_other_users');
                }
                if ($emp->level !== 'P') {
                    $user->employee = $emplo->idemp;
                    $user->network = $emp->network;
                    $user->zone = $emp->zone;
                    $user->institution = $emp->institution;
                    $user->branch = $emp->branch;
                } elseif ($emp->level === 'P') {
                    if ($privilege->level !== 'P') {
                        $user->employee = $emplo->idemp;
                        $user->network = Request::input('network');
                        $user->zone = Request::input('zone');
                        $user->institution = Request::input('institution');
                        $user->branch = Request::input('branch');
                    } elseif ($privilege->level === 'P') {
                        $user->platform = $emplo->idplat;
                    }
                }

                $user->save();
            } else {
                $emplo->update((array)$emplo);

                $user = User::getUser((int)$iduser);
                $user->username = Request::input('username');
                $user->email = Request::input('email');
                $user->privilege = $privilege->idpriv;
                if(Request::input('view_other_users') === 'Y') {
                    $user->view_other_users = Request::input('view_other_users');
                }
                if ($emp->level !== 'P') {
                    $user->employee = $emplo->idemp;
                    $user->network = $emp->network;
                    $user->zone = $emp->zone;
                    $user->institution = $emp->institution;
                    $user->branch = $emp->branch;
                } elseif ($emp->level === 'P') {
                    if ($privilege->level !== 'P') {
                        $user->employee = $emplo->idemp;
                        $user->network = Request::input('network');
                        $user->zone = Request::input('zone');
                        $user->institution = Request::input('institution');
                        $user->branch = Request::input('branch');
                    } elseif ($privilege->level === 'P') {
                        $user->platform = $emplo->idplat;
                    }
                }

                $user->update((array)$user);
            }

            DB::commit();
            if ($idemployee === null) {
                return Redirect::back()->with('success', trans('alertSuccess.usersave'));
            }
            return Redirect::back()->with('success', trans('alertSuccess.useredit'));
        } catch (\Exception $ex) {
            DB::rollBack();
            dd($ex);
            // $errorInfo = $ex->getPrevious()->errorInfo;
            // $index = array_key_last($errorInfo);
            // return Redirect::back()->with('danger', $errorInfo[$index]);

            if ($idemployee === null) {
                return Redirect::back()->with('danger', trans('alertDanger.usersave'));
            }
            return Redirect::back()->with('danger', trans('alertDanger.useredit'));
        }
    }

    public function reset()
    {
        DB::beginTransaction();
        try {
            $user = User::getUser(Request::input('userRes'));

            $user->login_no = null;
            $user->first_login = null;
            $user->password = Hash::make('user');

            $user->update((array)$user);

            DB::commit();
            return Redirect::back()->with('success', trans('alertSuccess.userres'));
        } catch (\Exception $ex) {
            DB::rollBack();
            dd($ex);
            return Redirect::back()->with('danger', trans('alertDanger.userres'));
        }
    }

    public function blun()
    {
        DB::beginTransaction();
        try {
            $user = User::getUser(Request::input('userBlun'));

            if ($user->login_status === 'F') {
                $user->login_status = 'B';
            } else {
                $user->login_status = 'F';
            }

            $user->update((array)$user);

            DB::commit();
            return Redirect::back()->with('success', trans('alertSuccess.userres'));
        } catch (\Exception $ex) {
            DB::rollBack();
            dd($ex);
            return Redirect::back()->with('danger', trans('alertDanger.userres'));
        }
    }

    public function update()
    {
        // dd(Request::all());
        try {
            $emp = User::getUser(Request::input('user'));

            if (Hash::check(Request::input('oldpass'), $emp->password)) {
                $emp->password = Hash::make(Request::input('password'));

                $log_date = date($emp->first_login, strtotime('+30 days'));
                $today = date('Y-m-d');

                $new_log_date = new \DateTime($log_date);
                $new_today = new \DateTime($today);

                $interval = $new_log_date->diff($new_today);

                if (((int)$emp->login_no === 0 && $emp->login_no === null) || $interval->days > 30) {
                  $emp->first_login = getsDate(now());
                }
                $emp->login_no = ++$emp->login_no;

                $emp->update((array)$emp);

                $sessions = Session::all();
                foreach ($sessions as $index => $session) {
                  if ($index !== 'device_token') {
                    Session::forget($index);
                  }
                }
            } else {
                return Redirect::back()->with('danger', trans('alertDanger.oldpasserror'));
            }

            Log::info("{$emp->username} " . trans('label.logout') . " " . trans('label.at') . " " . getsDateTime(now()));
            return Redirect::route('/');
        } catch (\Exception $ex) {
            Log::error($ex->getMessage());
            return Redirect::back()->with('danger', trans('alertDanger.useredit'));
        }
    }
    public function updatemcash()
    {
        // dd(Request::all());
        try {
            $emp = User::getUser(Request::input('user'));

            if (Hash::check(Request::input('oldpass'), $emp->password)) {
                $emp->password = Hash::make(Request::input('password'));

                $log_date = date($emp->first_login, strtotime('+30 days'));
                $today = date('Y-m-d');

                $new_log_date = new \DateTime($log_date);
                $new_today = new \DateTime($today);

                $interval = $new_log_date->diff($new_today);

                if (((int)$emp->login_no === 0 && $emp->login_no === null) || $interval->days > 30) {
                  $emp->first_login = getsDate(now());
                }
                $emp->login_no = ++$emp->login_no;

                $emp->update((array)$emp);

                $sessions = Session::all();
                foreach ($sessions as $index => $session) {
                  if ($index !== 'device_token') {
                    Session::forget($index);
                  }
                }
            } else {
                return Redirect::back()->with('danger', trans('alertDanger.oldpasserror'));
            }

            Log::info("{$emp->username} " . trans('label.logout') . " " . trans('label.at') . " " . getsDateTime(now()));
            return Redirect::route('mcash');
        } catch (\Exception $ex) {
            Log::error($ex->getMessage());
            return Redirect::back()->with('danger', trans('alertDanger.useredit'));
        }
    }


    public function change()
    {
        // dd(Request::input('user'));
        try {
            $emp = User::getUser(Request::input('user'));

            $emp->password = Hash::make(Request::input('password'));

            $log_date = date($emp->first_login, strtotime('+30 days'));
            $today = date('Y-m-d');

            $new_log_date = new \DateTime($log_date);
            $new_today = new \DateTime($today);

            $interval = $new_log_date->diff($new_today);

            if (((int)$emp->login_no === 0 && $emp->login_no === null) || $interval->days > 30) {
                $emp->first_login = getsDate(now());
            }
            $emp->login_no = ++$emp->login_no;

            $emp->update((array)$emp);

            return Redirect::route('change_logout', ['user' => Request::input('user')]);
        } catch (\Exception $ex) {
            Log::error($ex->getMessage());
            return Redirect::back()->with('danger', trans('alertDanger.useredit'));
        }
    }

    public function delete()
    {
        $iduser = Request::input('institute');

        DB::beginTransaction();
        try {
            $user = User::getUser($iduser);

            if ($user->employee !== null) {
                Employee::getEmployee($user->employee)->delete();
            }

            if ($user->platform !== null) {
                Platform::getPlatform($user->platform)->delete();
            }

            $user->delete();

            DB::commit();
            return Redirect::back()->with('success', trans('alertSuccess.userdel'));
        } catch (\Exception $ex) {
            DB::rollBack();
            $errorInfo = $ex->getPrevious()->errorInfo;
            $index = array_key_last($errorInfo);
            return Redirect::back()->with('danger', $errorInfo[$index]);
            //return Redirect::back()->with('danger', trans('alertDanger.userdel'));
        }
    }
}
