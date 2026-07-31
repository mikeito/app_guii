<?php

use App\Models\AccDate;
use App\Models\Cash;
use App\Models\Cash_Writing;
use App\Models\EntriesInit;
use App\Models\Branch_Param;
use App\Models\Commis_Tab;
use App\Models\Repartition_params;
use App\Models\Mcash_params;
use App\Models\Employee;
use App\Models\Priv_Menu;
use App\Models\Account;
use App\Models\AccPlan;
use App\Models\ValWriting;
use App\Models\Writing;
use Illuminate\Support\Facades\Session;
use phpDocumentor\Reflection\Types\Float_;

if (!function_exists('verifySession')) {
    /**
     * @param $key
     */
    function verifSession($key)
    {
        if (Session::has($key)) {
            return Session::get($key);
        }
        return null;
    }
}

if (!function_exists('verifPriv')) {
    /**
     * @param int $level
     * @param int $menu
     * @param int $privilege
     * @return bolean
     */
    function verifPriv(int $level, int $menu, int $privilege): bool
    {
        $result = true;

        switch ($level) {
            case 1:
                $priv = Priv_Menu::getVerifPrivMenu("menu_1", $menu, $privilege);
                if ($priv === null) {
                    $result = false;
                }
                break;
            case 2:
                $priv = Priv_Menu::getVerifPrivMenu("menu_2", $menu, $privilege);
                if ($priv === null) {
                    $result = false;
                }
                break;
            case 3:
                $priv = Priv_Menu::getVerifPrivMenu("menu_3", $menu, $privilege);
                if ($priv === null) {
                    $result = false;
                }
                break;
            case 4:
                $priv = Priv_Menu::getVerifPrivMenu("menu_4", $menu, $privilege);
                if ($priv === null) {
                    $result = false;
                }
                break;
            default:
                return false;
                break;

        }

        return $result;
    }
}

if (!function_exists('trimOver')) {
    /**
     * @param string $subject
     * @param $search
     * @return string
     * Used to remove blank spaces
     */
    function trimOver(string $subject = null, $search = null): string
    {
        if($subject !== null) {
            if ($search !== null) {
                return str_replace($search, '', $subject);
            }
            return str_replace(['(', ')'], '', $subject);
        }
        return 0;
    }
}
if (!function_exists('getLast')) {
    /**
     * @param string $subject
     * @param $search
     * @return string
     * Used to remove blank spaces
     */
    function getLast($subject = null): int
    {
        if($subject !== null) {
            if ($search !== null) {
                return str_replace($search, '', $subject);
            }
            return str_replace(['(', ')'], '', $subject);
        }
        return 0;
    }
}
if (!function_exists('verifOrgenerateAcc')) {
    /**
     * @param string $subject
     * @param $search
     * @return string
     * Used to remove blank spaces
     */
    function verifOrgenerateAcc(string $accplan)
    {
        $emp= Session::get('employee');
        $account= Account::getAccountBy(['accounts.accplan'=>(int)$accplan]);
        if($account==NULL){
            $Acc_Plan= AccPlan::getAccPlan((int)$accplan);
            $account= new Account();
            $account->accnumb = pad($Acc_Plan->plan_code, 12, 'right');
            $account->labelfr = $Acc_Plan->labelfr;
            $account->labeleng = $Acc_Plan->labeleng;
            $account->accplan = $Acc_Plan->idaccplan;
            $account->network = $emp->network;
            $account->zone = $emp->zone;
            $account->institution = $emp->institution;
            $account->branch = $emp->branch;
            $account->save();
        }
        return $account->idaccount;
    }
}
if (!function_exists('operation_fees')) {
    /**
     * @param int $amount
     * @param $search
     * @return string
     * Used to remove blank spaces
     */
    function operation_fees(int $amount):float{
        $emp= Session::get('employee');
        $param= Branch_Param::getBranchParam($emp->branch);
        if($param->commis=='P'){
            return ($amount*$param->com_perc)/100;
        }
        if($param->commis=='T'){
            $commisTabs= Commis_Tab::getCommisTabs($param->idbranch_param);
            foreach($commisTabs as $commisTab){
                if($amount>=$commisTab->start && $amount<=$commisTab->end){
                    return $commisTab->amount;
                }
            }
        }
    }
}

if (!function_exists('mcash_operation_fees')) {
    /**
     * @param int $amount
     * @param $search
     * @return string
     * Used to remove blank spaces
     */
    function mcash_operation_fees(int $amount):float{
        $emp= Session::get('mcashuser');
        $param= Branch_Param::getBranchParam($emp->branch);
        if($param->commis=='P'){
            return ($amount*$param->com_perc)/100;
        }
        if($param->commis=='T'){
            $commisTabs= Commis_Tab::getCommisTabs($param->	idbranch_param);

            foreach($commisTabs as $commisTab){
                if($amount>=$commisTab->start && $amount<=$commisTab->end){
                    return $commisTab->amount;
                }
            }
        }
    }
}

if (!function_exists('commis_repart')) {
    /**
     * @param int $amount
     * @param $search
     * @return string
     * Used to remove blank spaces
     */
    function commis_repart(int $commisAmt, $writnumb)
    {
        $emp= Session::get('employee');
        $branch_param= Branch_Param::getBranchParam($emp->branch);
        $repart_param= Repartition_params::getRepartitionParam($branch_param->idbranch_param);

        $accdate = AccDate::getOpenAccDate();


        // debit du compte de commission global
        $writing = new Writing();
        $writing->writnumb = $writnumb;
        $writing->account = $branch_param->commis_acc;
        $writing->operation = "Debit fees commission";
        $writing->debitamt = $commisAmt;
        $writing->accdate = $accdate->accdate;
        $writing->employee = $emp->iduser;
        $writing->network = $emp->network;
        $writing->zone = $emp->zone;
        $writing->institution = $emp->institution;
        $writing->branch = $emp->branch;
        $writing->represent = $emp->name.' '.$emp->surname;
        $writing->writ_type = 'I';
        $writing->save();

        $AccComBal = Account::getAccount($branch_param->commis_acc);
        $AccComBal->available -= $commisAmt;
        $AccComBal->update((array)$AccComBal);

        // repartition des commissions pour matstech
        $repartAmt= ($repart_param->matstech_perc*$commisAmt)/100;
        $writing = new Writing();
        $writing->writnumb = $writnumb;
        $writing->account = $repart_param->matstech_acc;
        $writing->operation = "Matstech fees commission";
        $writing->creditamt = $repartAmt;
        $writing->accdate = $accdate->accdate;
        $writing->employee = $emp->iduser;
        $writing->network = $emp->network;
        $writing->zone = $emp->zone;
        $writing->institution = $emp->institution;
        $writing->branch = $emp->branch;
        $writing->represent = $emp->name.' '.$emp->surname;
        $writing->writ_type = 'I';
        $writing->save();

        $AccComBal = Account::getAccount($repart_param->matstech_acc);
        $AccComBal->available -= $repartAmt;
        $AccComBal->update((array)$AccComBal);

        // repartition des commissions pour l'institution
        $repartAmt= ($repart_param->inst_perc*$commisAmt)/100;
        $writing = new Writing();
        $writing->writnumb = $writnumb;
        $writing->account = $repart_param->inst_acc;
        $writing->operation = "Institution fees commission";
        $writing->creditamt = $repartAmt;
        $writing->accdate = $accdate->accdate;
        $writing->employee = $emp->iduser;
        $writing->network = $emp->network;
        $writing->zone = $emp->zone;
        $writing->institution = $emp->institution;
        $writing->branch = $emp->branch;
        $writing->represent = $emp->name.' '.$emp->surname;
        $writing->writ_type = 'I';
        $writing->save();

        $AccComBal = Account::getAccount($repart_param->inst_acc);
        $AccComBal->available -= $repartAmt;
        $AccComBal->update((array)$AccComBal);

        // repartition des commissions pour l'agence
        $repartAmt= ($repart_param->branch_perc*$commisAmt)/100;
        $writing = new Writing();
        $writing->writnumb = $writnumb;
        $writing->account = $repart_param->branch_acc;
        $writing->operation = "Branch fees commission";
        $writing->creditamt = $repartAmt;
        $writing->accdate = $accdate->accdate;
        $writing->employee = $emp->iduser;
        $writing->network = $emp->network;
        $writing->zone = $emp->zone;
        $writing->institution = $emp->institution;
        $writing->branch = $emp->branch;
        $writing->represent = $emp->name.' '.$emp->surname;
        $writing->writ_type = 'I';
        $writing->save();

        $AccComBal = Account::getAccount($repart_param->branch_acc);
        $AccComBal->available -= $repartAmt;
        $AccComBal->update((array)$AccComBal);

        // repartition des commissions pour le collecteur
        $repartAmt= ($repart_param->coll_perc*$commisAmt)/100;
        $writing = new Writing();
        $writing->writnumb = $writnumb;
        $writing->account = $repart_param->coll_acc;
        $writing->operation = "Collector fees commission";
        $writing->creditamt = $repartAmt;
        $writing->accdate = $accdate->accdate;
        $writing->employee = $emp->iduser;
        $writing->network = $emp->network;
        $writing->zone = $emp->zone;
        $writing->institution = $emp->institution;
        $writing->branch = $emp->branch;
        $writing->represent = $emp->name.' '.$emp->surname;
        $writing->writ_type = 'I';
        $writing->save();

        $AccComBal = Account::getAccount($repart_param->coll_acc);
        $AccComBal->available -= $repartAmt;
        $AccComBal->update((array)$AccComBal);
        return true;


    }
}
if (!function_exists('mcommis_repart')) {
    /**
     * @param int $amount
     * @param $search
     * @return string
     * Used to remove blank spaces
     */
    function mcommis_repart(int $commisAmt,$writnumb,$employee)
    {
        $emp= Employee::getCollectorBy(['U.iduser'=> $employee]);
        $branch_param= Branch_Param::getBranchParam($emp->branch);
        $repart_param= Repartition_params::getRepartitionParam($branch_param->idbranch_param);

        $accdate = AccDate::getOpenAccDate();


        // debit du compte de commission global
        $writing = new Writing();
        $writing->writnumb = $writnumb;
        $writing->account = $branch_param->commis_acc;
        $writing->operation = "Commission to distribute";
        $writing->debitamt = $commisAmt;
        $writing->accdate = $accdate->accdate;
        $writing->employee = $emp->iduser;
        $writing->network = $emp->network;
        $writing->zone = $emp->zone;
        $writing->institution = $emp->institution;
        $writing->branch = $emp->branch;
        $writing->represent = $emp->name.' '.$emp->surname;
        $writing->writ_type = 'I';
        $writing->save();

        $AccComBal = Account::getAccount($branch_param->commis_acc);
        $AccComBal->available -= $commisAmt;
        $AccComBal->update((array)$AccComBal);

        // repartition des commissions pour matstech
        $repartAmt= ($repart_param->matstech_perc*$commisAmt)/100;
        $writing = new Writing();
        $writing->writnumb = $writnumb;
        $writing->account = $repart_param->matstech_acc;
        $writing->operation = "Matstech commission";
        $writing->creditamt = $repartAmt;
        $writing->accdate = $accdate->accdate;
        $writing->employee = $emp->iduser;
        $writing->network = $emp->network;
        $writing->zone = $emp->zone;
        $writing->institution = $emp->institution;
        $writing->branch = $emp->branch;
        $writing->represent = $emp->name.' '.$emp->surname;
        $writing->writ_type = 'I';
        $writing->save();

        $AccComBal = Account::getAccount($repart_param->matstech_acc);
        $AccComBal->available -= $repartAmt;
        $AccComBal->update((array)$AccComBal);

        // repartition des commissions pour l'institution
        $repartAmt= ($repart_param->inst_perc*$commisAmt)/100;
        $writing = new Writing();
        $writing->writnumb = $writnumb;
        $writing->account = $repart_param->inst_acc;
        $writing->operation = "Institution commission";
        $writing->creditamt = $repartAmt;
        $writing->accdate = $accdate->accdate;
        $writing->employee = $emp->iduser;
        $writing->network = $emp->network;
        $writing->zone = $emp->zone;
        $writing->institution = $emp->institution;
        $writing->branch = $emp->branch;
        $writing->represent = $emp->name.' '.$emp->surname;
        $writing->writ_type = 'I';
        $writing->save();

        $AccComBal = Account::getAccount($repart_param->inst_acc);
        $AccComBal->available -= $repartAmt;
        $AccComBal->update((array)$AccComBal);

        // repartition des commissions pour l'agence
        $repartAmt= ($repart_param->branch_perc*$commisAmt)/100;
        $writing = new Writing();
        $writing->writnumb = $writnumb;
        $writing->account = $repart_param->branch_acc;
        $writing->operation = "Branch commission";
        $writing->creditamt = $repartAmt;
        $writing->accdate = $accdate->accdate;
        $writing->employee = $emp->iduser;
        $writing->network = $emp->network;
        $writing->zone = $emp->zone;
        $writing->institution = $emp->institution;
        $writing->branch = $emp->branch;
        $writing->represent = $emp->name.' '.$emp->surname;
        $writing->writ_type = 'I';
        $writing->save();

        $AccComBal = Account::getAccount($repart_param->branch_acc);
        $AccComBal->available -= $repartAmt;
        $AccComBal->update((array)$AccComBal);

        // repartition des commissions pour le collecteur
        $repartAmt= ($repart_param->coll_perc*$commisAmt)/100;
        $writing = new Writing();
        $writing->writnumb = $writnumb;
        $writing->account = $repart_param->coll_acc;
        $writing->operation = "Collector commission";
        $writing->creditamt = $repartAmt;
        $writing->accdate = $accdate->accdate;
        $writing->employee = $emp->iduser;
        $writing->network = $emp->network;
        $writing->zone = $emp->zone;
        $writing->institution = $emp->institution;
        $writing->branch = $emp->branch;
        $writing->represent = $emp->name.' '.$emp->surname;
        $writing->writ_type = 'I';
        $writing->save();

        $AccComBal = Account::getAccount($repart_param->coll_acc);
        $AccComBal->available -= $repartAmt;
        $AccComBal->update((array)$AccComBal);
        return true;


    }
}
if (!function_exists('commis_mcash_repart')) {
    /**
     * @param int $amount
     * @param $search
     * @return string
     * Used to remove blank spaces
     */
    function commis_mcash_repart(int $commisAmt, int $writnumb)
    {
        $emp= Session::get('mcashuser');
        $branch_param= Branch_Param::getBranchParam($emp->branch);
        $repart_param= Mcash_params::getMcashParam($emp->branch);

        $accdate = AccDate::getOpenAccDate();


        // debit du compte de commission global
        $writing = new Writing();
        $writing->writnumb = $writnumb;
        $writing->account = $branch_param->commis_acc;
        $writing->operation = "commission to distribute";
        $writing->debitamt = $commisAmt;
        $writing->accdate = $accdate->accdate;
        $writing->network = $emp->network;
        $writing->zone = $emp->zone;
        $writing->institution = $emp->institution;
        $writing->branch = $emp->branch;
        $writing->represent = $emp->name.' '.$emp->surname;
        $writing->writ_type = 'I';
        $writing->save();

        $AccComBal = Account::getAccount($branch_param->commis_acc);
        $AccComBal->available -= $commisAmt;
        $AccComBal->update((array)$AccComBal);

        // repartition des commissions pour matstech
        $repartAmt= ($repart_param->matstech_perc*$commisAmt)/100;
        $writing = new Writing();
        $writing->writnumb = $writnumb;
        $writing->account = $repart_param->matstech_acc;
        $writing->operation = "Matstech commission";
        $writing->creditamt = $repartAmt;
        $writing->accdate = $accdate->accdate;
        $writing->network = $emp->network;
        $writing->zone = $emp->zone;
        $writing->institution = $emp->institution;
        $writing->branch = $emp->branch;
        $writing->represent = $emp->name.' '.$emp->surname;
        $writing->writ_type = 'I';
        $writing->save();

        $AccComBal = Account::getAccount($repart_param->matstech_acc);
        $AccComBal->available -= $repartAmt;
        $AccComBal->update((array)$AccComBal);

        // repartition des commissions pour l'institution
        $repartAmt= ($repart_param->inst_perc*$commisAmt)/100;
        $writing = new Writing();
        $writing->writnumb = $writnumb;
        $writing->account = $repart_param->inst_acc;
        $writing->operation = "Institution commission";
        $writing->creditamt = $repartAmt;
        $writing->accdate = $accdate->accdate;
        $writing->network = $emp->network;
        $writing->zone = $emp->zone;
        $writing->institution = $emp->institution;
        $writing->branch = $emp->branch;
        $writing->represent = $emp->name.' '.$emp->surname;
        $writing->writ_type = 'I';
        $writing->save();

        $AccComBal = Account::getAccount($repart_param->inst_acc);
        $AccComBal->available -= $repartAmt;
        $AccComBal->update((array)$AccComBal);

        $repartAmt= ($repart_param->branch_perc*$commisAmt)/100;
        $writing = new Writing();
        $writing->writnumb = $writnumb;
        $writing->account = $repart_param->branch_acc;
        $writing->operation = "Institution commission";
        $writing->creditamt = $repartAmt;
        $writing->accdate = $accdate->accdate;
        $writing->network = $emp->network;
        $writing->zone = $emp->zone;
        $writing->institution = $emp->institution;
        $writing->branch = $emp->branch;
        $writing->represent = $emp->name.' '.$emp->surname;
        $writing->writ_type = 'I';
        $writing->save();

        $AccComBal = Account::getAccount($repart_param->branch_acc);
        $AccComBal->available -= $repartAmt;
        $AccComBal->update((array)$AccComBal);

        return true;
    }
}

if (!function_exists('changeFormat')) {
    /**
     * @param string $date
     * @return string
     */
    function changeFormat(string $date): string
    {
        //return Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $date)->format('d/m/Y');
        return date('d/m/Y', strtotime($date));
    }
}

if (!function_exists('getsDate')) {
    /**
     * @param string $date
     * @return false|string
     */
    function getsDate(string $date)
    {
        return date('Y-m-d', strtotime($date));
    }
}
if (!function_exists('cashInc')) {
    /**
     * @param string $date
     * @return false|string
     */
    function cashInc(int $amount, $idcash)
    {
        $cash= Cash::getCash($idcash);
        $montant= $amount;
        $mon1 = 10000;
        $mon2 = 5000;
        $mon3 = 2000;
        $mon4 = 1000;
        $mon5 = 500;
        $mon6 = 500;
        $mon7 = 100;
        $mon8 = 50;
        $mon9 = 25;
        $mon10 = 10;
        $mon11 = 5;
        $mon12 = 1;
            // Calculer le nombre de chaque billet/monnaie à utiliser
        $nbMon1 = floor($montant / $mon1);
        $montant -= $nbMon1 * $mon1;
            $nbMon2 = floor($montant / $mon2);
        $montant -= $nbMon2 * $mon2;
            $nbMon3 = floor($montant / $mon3);
        $montant -= $nbMon3 * $mon3;
            $nbMon4 = floor($montant / $mon4);
        $montant -= $nbMon4 * $mon4;
            $nbMon5 = floor($montant / $mon5);
        $montant -= $nbMon5 * $mon5;
            $nbMon6 = floor($montant / $mon6);
        $montant -= $nbMon6 * $mon6;
            $nbMon7 = floor($montant / $mon7);
        $montant -= $nbMon7 * $mon7;
            $nbMon8 = floor($montant / $mon8);
        $montant -= $nbMon8 * $mon8;
            $nbMon9 = floor($montant / $mon9);
        $montant -= $nbMon9 * $mon9;
            $nbMon10 = floor($montant / $mon10);
        $montant -= $nbMon10 * $mon10;
            $nbMon11 = floor($montant / $mon11);
        $montant -= $nbMon11 * $mon11;
            $nbMon12 = floor($montant / $mon12);
        $montant -= $nbMon12 * $mon12;
            // Mettre à jour les valeurs dans la table cash
        $cash->mon1 += (int)$nbMon1;
        $cash->mon2 += (int)$nbMon2;
        $cash->mon3 += (int)$nbMon3;
        $cash->mon4 += (int)$nbMon4;
        $cash->mon5 += (int)$nbMon5;
        $cash->mon6 += (int)$nbMon6;
        $cash->mon7 += (int)$nbMon7;
        $cash->mon8 += (int)$nbMon8;
        $cash->mon9 += (int)$nbMon9;
        $cash->mon10 += (int)$nbMon10;
        $cash->mon11 += (int)$nbMon11;
        $cash->mon12 += (int)$nbMon12;
        $cash->total_amt += $amount;
        $cash->update((array)$cash);
        return $cash;
    }
}
if (!function_exists('cashDec')) {
    /**
     * @param string $date
     * @return false|string
     */
    function cashDec(int $amount, $idcash){
        $cash = Cash::getCash($idcash);
        $montant = $amount;
        $totalBil=0;
        $mon = [
            10000, 5000, 2000, 1000, 500, 500, 100, 50, 25, 10, 5, 1
        ];
        $monAttributes = ['mon1', 'mon2', 'mon3', 'mon4', 'mon5', 'mon6', 'mon7', 'mon8', 'mon9', 'mon10', 'mon11', 'mon12'];
        // Calculer le nombre de chaque billet/monnaie à décrémenter
        if($montant <= $cash->total_amt){

            foreach ($monAttributes as $key => $attribute) {
                $monValue = $mon[$key];
                $nbMon = min((int)floor($montant / $monValue), $cash->$attribute);
                $montant -= $nbMon * $monValue;
                // Vérifier si la décrémentation est possible pour l'attribut courant
                if ($nbMon > 0 && $cash->$attribute >= $nbMon) {
                    $cash->$attribute -= $nbMon;
                    $totalBil+=$nbMon*$monValue;
                }
            }
            if((int)$totalBil !== (int)$amount){
                return false;
            }
        }else{
            return false;
        }
        $cash->total_amt -= $amount;
        $cash->update((array)$cash);
        return $cash;
    }
}

if (!function_exists('getsTime')) {
    /**
     * @param string $date
     * @return false|string
     */
    function getsTime(string $date)
    {
        return date('H:i:s', strtotime($date));
    }
}

if (!function_exists('getsDateTime')) {
    /**
     * @param string $date
     * @return false|string
     */
    function getsDateTime(string $date)
    {
        return date('d/m/Y H:i:s', strtotime($date));
    }
}

if (!function_exists('formDate')) {
    /**
     * @param string $date
     * @return false|string
     */
    function formDate(string $date = null)
    {
        if ($date === null) {
            return date('ymd');
        }
        return date('ymd', strtotime($date));
    }
}

if (!function_exists('dbDate')) {
    /**
     * @param string $date
     * @return false|string
     */
    function dbDate(string $date = null)
    {
        if ($date !== null) {
            return date('Y/m/d', strtotime($date));
        }
        return null;
    }
}

if (!function_exists('pad')) {
    /**
     * @param $number
     * @param int $size
     * @param string $type
     * @return string
     */
    function pad($number, int $size = 2, $type = 'left')
    {
        if ($type !== 'left') {
            return str_pad($number, $size, 0, STR_PAD_RIGHT);
        }
        return str_pad($number, $size, 0, STR_PAD_LEFT);
    }
}

if (!function_exists('substrWords')) {
    /**
     * @param string $text
     * @param int $size
     * @return string
     */
    function substrWords(string $text, int $size = 2)
    {
        $length = strlen($text);
        if ($length < $size) {
            $output = $text;
            for ($i = 0; $i < ($size - $length); $i++) {
                $output .= '0';
            }
            return $output;
        }
        return substr($text, 0, $size);
    }
}

if (!function_exists('money')) {
    /**
     * @param $number
     * @param string $decimals
     * @param string $dec_point
     * @param string $thousands_point
     * @return string
     */
    function money($number, $decimals = '', $dec_point = ' ', $thousands_point = ' ')
    {
        if ($decimals !== null) {
            $len = count(explode('.', (string)$number));
            $decimals = $len > 1 ? $len : 0;
        }

        if ($dec_point === null) {
            $dec_point = '.';
        }

        if ($thousands_point === null) {
            $thousands_point = ',';
        }

        $number = number_format($number, $decimals);

        $number = str_replace(',', $dec_point, $number);

        $splitNum = explode($dec_point, $number);
        $splitNum[0] = str_replace('/\B(?=(\d{3})+(?!\d))/g', $thousands_point, $splitNum[0]);

        return implode($dec_point, $splitNum);
    }
}

if (!function_exists('digitToWord')) {
    /**
     * @param $number
     * @return string|null
     */
    function digitToWord($number)
    {
        $emp = Session::get('employee');

        if ($number !== 0) {
            $convert = '';
            if ($emp->lang === 'fr') {
                $convert = new NumberFormatter('fr', NumberFormatter::SPELLOUT);
            } else {
                $convert = new NumberFormatter('en', NumberFormatter::SPELLOUT);
            }
            return strtoupper($convert->format($number));
        }
        return null;
    }
}

if (!function_exists('totCash')) {
    /**
     * @param array $numbers
     * @return int|mixed
     */
    function totCash(array $numbers)
    {
        $total = 0;

        foreach ($numbers as $number) {
            $total += $number;
        }
        return $total;
    }
}

if (!function_exists('compareCash')) {
    /**
     * @param array $numbers_1
     * @param array $numbers_2
     * @return bool
     */
    function compareCash(array $numbers_1, array $numbers_2)
    {
        foreach ($numbers_1 as $key => $number_1) {
            if ($number_1 < $numbers_2[$key]) {
                return false;
            }
        }
        return true;
    }
}

if (!function_exists('cashOpen')) {
    /**
     * @param int|null $employee
     * @return bool
     */
    function cashOpen(int $employee = null)
    {
        if ($employee !== null) {
            return Cash::getEmpCashOpen($employee) !== null;
        }
        return Cash::getEmpCashOpen() !== null;
    }
}

if (!function_exists('cashEmpty')) {
    /**
     * @param int|null $employee
     * @return mixed
     */
    function cashEmpty(int $employee = null)
    {
        $emp = Session::get('employee');
        $cash = null;

        if ($employee === null) {
            $cash = Cash::getEmpCash($emp->iduser);
        } else {
            $cash = Cash::getEmpCash($employee);
        }
        return Cash::getSumBillet($cash->idcash)->total;
    }
}

if (!function_exists('cashReOpen')) {
    /**
     * @return bool
     */
    function cashReOpen()
    {
        return Cash::getEmpCashReopen() === null;
    }
}

if (!function_exists('dateOpen')) {
    /**
     * @return bool
     */
    function dateOpen(int $branch = null)
    {
        if ($branch !== null) {
            return AccDate::getOpenAccDate($branch) !== null;
        }
        return AccDate::getOpenAccDate() !== null;
    }
}

if (!function_exists('getWritNumb')) {
    /**
     * @return int|mixed
     */
    function getWritNumb(int $branch = null)
    {
        $writnumb = 1;
        $writing = null;
        $valwriting = null;

        if ($branch === null) {
            $writing = Writing::getLast();
            $valwriting = ValWriting::getLast();
        } else {
            $writing = Writing::getLast($branch);
            $valwriting = ValWriting::getLast($branch);
        }

        if ($writing !== null && $valwriting === null) {
            $writnumb += $writing->writnumb;
        }
        if ($writing === null && $valwriting !== null) {
            $writnumb += $valwriting->writnumb;
        }
        if ($writing !== null && $valwriting !== null) {
            $writnumb += $writing->writnumb;
        }


        return $writnumb;
    }
}
if (!function_exists('getWritNumbM')) {
    /**
     * @return int|mixed
     */
    function getWritNumbM(int $branch = null)
    {
        $writnumb = 1;
        $writing = null;
        $valwriting = null;

        if ($branch === null) {
            $writing = Writing::getLastM();
            $valwriting = ValWriting::getLast();
        } else {
            $writing = Writing::getLast($branch);
            $valwriting = ValWriting::getLast($branch);
        }

        if ($writing !== null && $valwriting === null) {
            $writnumb += $writing->writnumb;
        }
        if ($writing === null && $valwriting !== null) {
            $writnumb += $valwriting->writnumb;
        }
        if ($writing !== null && $valwriting !== null) {
            $writnumb += $writing->writnumb;
        }


        return $writnumb;
    }
}

if (!function_exists('getEntriesWritNumb')) {
    /**
     * @return int|mixed
     */
    function getEntriesWritNumb()
    {
        $writnumb = 1;
        $writing = EntriesInit::getLast();
        if ($writing !== null) {
            $writnumb += $writing->writnumb;
        }

        return $writnumb;
    }
}

if (!function_exists('getCashWritNumb')) {
    /**
     * @return int|mixed
     */
    function getCashWritNumb()
    {
        $writnumb = 1;
        $writing = Cash_Writing::getLast();
        if ($writing !== null) {
            $writnumb += $writing->writnumb;
        }

        return $writnumb;
    }
}

if (!function_exists('formSeries')) {
    /**
     * @param int $numb
     * @param int|null $branch
     * @return string
     */
    function formSeries(int $numb, int $branch = null)
    {
        if ($branch === null) {
            $emp = Session::get('employee');
            $branch = $emp->branch;
        }

        return formDate() . '' . pad($branch) . '' . pad($numb, 6);
    }
}

if (!function_exists('formWriting')) {
    /**
     * @param string $date
     * @param int $network
     * @param int $zone
     * @param int $institution
     * @param int $branch
     * @param int $numb
     * @return string
     */
    function formWriting(string $prefix, int $numb, $date= 'Y')
    {
        if($date=='Y'){
            return $prefix. '' .formDate()  . '' . pad($numb, 5);
            
        }
        return $prefix. '' . pad($numb, 5);
        
    }
}

if (!function_exists('creditor')) {
    /**
     * @param object|null $acc_plan
     * @return bool
     */
    function creditor(object $acc_plan = null)
    {
        if((int)$acc_plan->class === 1 ||
            ((int)substrWords($acc_plan->plan_code, 2) === 28 || (int)substrWords($acc_plan->plan_code, 2) === 29) ||
            ((int)substrWords($acc_plan->plan_code, 2) === 37) ||
            ((int)substrWords($acc_plan->plan_code, 2) === 40 || (int)substrWords($acc_plan->plan_code, 2) === 41 || (int)substrWords($acc_plan->plan_code, 2) === 42 || (int)substrWords($acc_plan->plan_code, 2) === 47 || (int)substrWords($acc_plan->plan_code, 2) === 48 || (int)substrWords($acc_plan->plan_code, 2) === 49) ||
            ((int)substrWords($acc_plan->plan_code, 2) === 58 || (int)substrWords($acc_plan->plan_code, 2) === 59) ||
            (int)$acc_plan->class === 7 ||
            (int)$acc_plan->class === 8
        ) {
            return true;
        } else {
            return false;
        }
    }
}

if (!function_exists('debitor')) {
    /**
     * @param object|null $acc_plan
     * @return bool
     */
    function debitor(object $acc_plan = null)
    {
        if((int)$acc_plan->class === 2 ||
            ((int)substrWords($acc_plan->plan_code, 2) !== 28 || (int)substrWords($acc_plan->plan_code, 2) !== 29) ||
            ((int)substrWords($acc_plan->plan_code, 2) !== 37) ||
            ((int)substrWords($acc_plan->plan_code, 2) !== 40 || (int)substrWords($acc_plan->plan_code, 2) !== 41 || (int)substrWords($acc_plan->plan_code, 2) !== 42 || (int)substrWords($acc_plan->plan_code, 2) !== 47 || (int)substrWords($acc_plan->plan_code, 2) !== 48 || (int)substrWords($acc_plan->plan_code, 2) !== 49) ||
            ((int)substrWords($acc_plan->plan_code, 2) !== 58 || (int)substrWords($acc_plan->plan_code, 2) !== 59) ||
            (int)$acc_plan->class === 6 ||
            (int)$acc_plan->class === 9
        ) {
            return true;
        } else {
            return false;
        }
    }
}

if (!function_exists('prev_date')) {
    /**
     * @param string $date
     * @return false|string
     */
    function prev_date(string $date = null)
    {
        if(!$date) {
            $date = now();
        }
        return date('Y-m', strtotime('-1 month', strtotime($date)));
    }
}

if (!function_exists('backupDB')) {

    /**
     * @param string $host
     * @param string $user
     * @param string $pass
     * @param string $name
     * @param bool $backup_name
     * @param int|null $network
     * @param int|null $institution
     * @param bool $tables
     */
    function backupDB(string $host, string $user, string $pass, string $name, $backup_name = false, int $network = null, int $institution = null, $tables = false)
    {
        set_time_limit(3000);

        $mysqli = new mysqli($host, $user, $pass, $name);
        $mysqli->select_db($name);
        $mysqli->query("SET NAMES 'utf8'");
        $queryTables = $mysqli->query('SHOW TABLES');

        while ($row = $queryTables->fetch_row()) {
            $target_tables[] = $row[0];
        }

        if ($tables !== false) {
            $target_tables = array_intersect($target_tables, $tables);
        }

        $content = "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\r\nSET time_zone = \"+00:00\";\r\n\r\n\r\n/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;\r\n/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;\r\n/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;\r\n/*!40101 SET NAMES utf8 */;\r\n--\r\n-- Database: `" . $name . "`\r\n--\r\n\r\n\r\n";

        $errors = [];

        foreach ($target_tables as $table) {
            if (empty($table)) {
                continue;
            }

            $result = $mysqli->query('SELECT * FROM `' . $table . '` WHERE institution = ' . $institution . ' AND network = '. $network);

            if ($result === false) {
                $errors = [$table];
            } else {
                $fields_amount = $result->field_count;
                $rows_num = $mysqli->affected_rows;

                $res = $mysqli->query('SHOW CREATE TABLE ' . $table);
                $TableMLine = $res->fetch_row();
                $content .= "\n\n" . $TableMLine[1] . ";\n\n";
                $TableMLine[1] = str_ireplace('CREATE TABLE `', 'CREATE TABLE IF NOT EXISTS `', $TableMLine[1]);
                for ($i = 0, $st_counter = 0; $i < $fields_amount; $i++, $st_counter = 0) {
                    while ($row = $result->fetch_row()) { //when started (and every after 100 command cycle):
                        if ($st_counter % 100 == 0 || $st_counter == 0) {
                            $content .= "\nINSERT INTO " . $table . " VALUES";
                        }
                        $content .= "\n(";
                        for ($j = 0; $j < $fields_amount; $j++) {
                            $row[$j] = str_replace("\n", "\\n", addslashes($row[$j]));
                            if (isset($row[$j])) {
                                $content .= '"' . $row[$j] . '"';
                            } else {
                                $content .= '""';
                            }
                            if ($j < ($fields_amount - 1)) {
                                $content .= ',';
                            }
                        }
                        $content .= ")";
                        //every after 100 command cycle [or at last line] ....p.s. but should be inserted 1 cycle eariler
                        if ((($st_counter + 1) % 100 == 0 && $st_counter != 0) || $st_counter + 1 == $rows_num) {
                            $content .= ";";
                        } else {
                            $content .= ",";
                        }
                        $st_counter = $st_counter + 1;
                    }
                }
                $content .= "\n\n\n";
            }
        }

        if (!empty($errors)) {
            dd($errors);
        }

        $content .= "\r\n\r\n/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;\r\n/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;\r\n/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;";
        $backup_name = $backup_name ? $backup_name : $name . '___(' . date('H-i-s') . '_' . date('d-m-Y') . ').sql';
        ob_get_clean();
        header('Content-Type: application/octet-stream');
        header("Content-Transfer-Encoding: Binary");
        header('Content-Length: ' . (function_exists('mb_strlen') ? mb_strlen($content, '8bit') : strlen($content)));
        header("Content-disposition: attachment; filename=\"" . $backup_name . "\"");
        echo $content;
        exit;
    }
}

if (!function_exists('restoreDB')) {

    /**
     * @param string $host
     * @param string $user
     * @param string $pass
     * @param string $dbname
     * @param $sql_file_OR_content
     * @return string
     */
    function restoreDB(string $host, string $user, string $pass, string $dbname, $sql_file_OR_content)
    {
        set_time_limit(3000);
        $SQL_CONTENT = (strlen($sql_file_OR_content) > 300 ? $sql_file_OR_content : file_get_contents($sql_file_OR_content));
        $allLines = explode("\n", $SQL_CONTENT);
        $mysqli = new mysqli($host, $user, $pass, $dbname);
        if (mysqli_connect_errno()) {
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
        }
        $zzzzzz = $mysqli->query('SET foreign_key_checks = 0');
        preg_match_all("/\nCREATE TABLE(.*?)\`(.*?)\`/si", "\n" . $SQL_CONTENT, $target_tables);
        foreach ($target_tables[2] as $table) {
            $mysqli->query('DROP TABLE IF EXISTS ' . $table);
        }
        $zzzzzz = $mysqli->query('SET foreign_key_checks = 1');
        $mysqli->query("SET NAMES 'utf8'");
        $templine = '';    // Temporary variable, used to store current query
        foreach ($allLines as $line) {                                            // Loop through each line
            if (substr($line, 0, 2) != '--' && $line != '') {
                $templine .= $line;    // (if it is not a comment..) Add this line to the current segment
                if (substr(trim($line), -1, 1) == ';') {        // If it has a semicolon at the end, it's the end of the query
                    if (!$mysqli->query($templine)) {
                        print('Error performing query \'<strong>' . $templine . '\': ' . $mysqli->error . '<br /><br />');
                    }
                    $templine = ''; // set variable to empty, to start picking up the lines after ";"
                }
            }
        }
        return 'Importing finished. Now, Delete the import file.';
    }
}
