<?php

use Illuminate\Support\Facades\Session;

$member = 'Member';

if (Session::exists('employee')) {
    $emp = Session::get('employee');

    if ($emp->collector !== null) {
        $member = 'Customer';
    }
}

return [
    /*
    |--------------------------------------------------------------------------
    | Modals Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used by this paginator library to build
    | this simple pagination links. You are free to change them to anything
    | you want to customize your views to better match your application.
    |
    */
    'ope_text' => 'Do you want to save this operation ?',
    'delete_text' => 'You are about deleting this element. Do you really want to delete it?',
    'update_text' => 'You are about updating this element. Do you really want to update it?',
    'mcashcolldig_text'=>'Sorry! A code must contain 5 characters',
    'mcashnocoll_text'=>'Sorry! This code does not match any agent',
    'mcashnomer_text'=>'impossible! This account is not a merchant account',
    'mcashnosup_text'=>'impossible! This account is not a supermarket account',
    'mcashtome_text'=>'impossible! you cannot transfer to your account',
    'mcashmach_text'=>'sorry no account matches this number',
    'mcashamt_text'=>'Please enter an amount',
    'mcashbal_text'=>'Sorry your balance is insufficient',
    'mcash_from'=> 'from',
    'mcash_to'=> 'to',
    'mcashacc_to'=> 'to your',
    'mcashtrans_text'=> 'You are about sending ',
    'mcashwithdraw_text'=> 'You are about withdrawing ',
    'netsave_text' => 'You are about creating a network.\nDo you really want to create this network?',
    'netedit_text' => 'You are about updating a network.\nDo you really want to update this network?',
    'netdel_text' => 'You are about deleting a network.\nDo you really want to delete this network?',

    'zonesave_text' => 'You are about creating a zone.\nDo you really want to create this zone?',
    'zonedit_text' => 'You are about updating a zone.\nDo you really want to update this zone?',
    'zonedel_text' => 'You are about deleting a zone.\nDo you really want to delete this zone?',

    'typemvtstocksave_text' => 'You are about creating a stock movement stype. Do you really want to create it?',
    'typemvtstockedit_text' => 'You are about editing a stock movement stype. Do you really want to edit it?',
    'typemvtstockdel_text' => 'You are about deleting a stock movement stype. Do you really want to delete it?',

    'instsave_text' => 'You are about creating a institution.\nDo you really want to create this institution?',
    'instdit_text' => 'You are about updating a institution.\nDo you really want to update this institution?',
    'instdel_text' => 'You are about deleting a institution.\nDo you really want to delete this institution?',
    
    'bransave_text' => 'You are about creating a branch.\nDo you really want to create this branch?',
    'brandit_text' => 'You are about updating a branch.\nDo you really want to update this branch?',
    'brandel_text' => 'You are about deleting a branch.\nDo you really want to delete this branch?',
    
    'usersave_text' => 'You are about creating a user.\nDo you really want to create this user?',
    'userdit_text' => 'You are about updating a user.\nDo you really want to update this user?',
    'userdel_text' => 'You are about deleting a user.\nDo you really want to delete this user?',

    'counsave_text' => 'You are about creating a country.\nDo you really want to create this country?',
    'counedit_text' => 'You are about updating a country.\nDo you really want to update this country?',
    'coundel_text' => 'You are about deleting a country.\nDo you really want to delete this country?',

    'regsave_text' => 'You are about creating a region.\nDo you really want to create this region?',
    'regedit_text' => 'You are about updating a region.\nDo you really want to update this region?',
    'regdel_text' => 'You are about deleting a region.\nDo you really want to delete this region?',

    'divsave_text' => 'You are about creating a division.\nDo you really want to create this division?',
    'divedit_text' => 'You are about updating a division.\nDo you really want to update this division?',
    'divdel_text' => 'You are about deleting a division.\nDo you really want to delete this division?',

    'subdivsave_text' => 'You are about creating a sub division.\nDo you really want to create this sub division?',
    'subdivedit_text' => 'You are about updating a sub division.\nDo you really want to update this sub division?',
    'subdivdel_text' => 'You are about deleting a sub division.\nDo you really want to delete this sub division?',

    'townsave_text' => 'You are about creating a town.\nDo you really want to create this town?',
    'townedit_text' => 'You are about updating a town.\nDo you really want to update this town?',
    'towndel_text' => 'You are about deleting a town.\nDo you really want to delete this town?',

    'opesave_text' => 'You are about creating an operation.\nDo you really want to create this operarion?',
    'opeedit_text' => 'You are about updating an operation.\nDo you really want to update this operarion?',
    'opedel_text' => 'You are about deleting an operation.\nDo you really want to delete this operarion?',

    'cassave_text' => 'You are about creating a till.\nDo you really want to create this till?',
    'casedit_text' => 'You are about updating a till.\nDo you really want to update this till?',
    'casedel_text' => 'You are about deleting a till.\nDo you really want to delete this till?',
    
    'bansave_text' => 'You are about creating a bank.\nDo you really want to create this bank?',
    'banedit_text' => 'You are about updating a bank.\nDo you really want to update this bank?',
    'banedel_text' => 'You are about deleting a bank.\nDo you really want to delete this bank?',

    'backup_text' => 'You are about creating a backup.\nDo you really want to create this backup?',
    'backupedit_text' => 'You are about updating a backup.\nDo you really want to update this backup?',
    'backupdel_text' => 'You are about deleting a backup.\nDo you really want to delete this backup?',

    'cursave_text' => 'You are about creating a currency.\nDo you really want to create this currency?',
    'curedit_text' => 'You are about updating a currency.\nDo you really want to update this currency?',
    'curdel_text' => 'You are about deleting a currency.\nDo you really want to delete this currency?',

    'devicesave_text' => 'You are about creating a device.\nDo you really want to create this device?',
    'deviceedit_text' => 'You are about updating a device.\nDo you really want to update this device?',
    'deviceblun_text' => 'You are about blocking a device.\nDo you really want to block this device?',
    'devicedel_text' => 'You are about deleting a device.\nDo you really want to delete this device?',

    'profsave_text' => 'You are about creating a profession.\nDo you really want to create this profession?',
    'profedit_text' => 'You are about updating a profession.\nDo you really want to update this profession?',
    'profdel_text' => 'You are about deleting a profession.\nDo you really want to delete this profession?',

    'collsave_text' => 'You are about creating a collector.\nDo you really want to create this collector?',
    'colledit_text' => 'You are about updating a collector.\nDo you really want to update this collector?',
    'colldel_text' => 'You are about deleting a collector.\nDo you really want to delete this collector?',
    'coldel_text' => 'You are about deleting a collector.\nDo you really want to delete this collector?',
    
    'open_text' => 'You are about opening a till.\nDo you really want to open this till?',
    'close_text' => 'You are about closing a till.\nDo you really want to close this till?',
    'reopen_text' => 'You are about reopening a till.\nDo you really want to reopen this till?',
    
    'opendate_text' => 'You are about opening an account date.\nDo you really want to open this account date?',
    'closedate_text' => 'You are about closing an account date.\nDo you really want to close this account date?',
    'adjdate_text' => 'You are about adjusting an account date.\nDo you really want to adjust this account date?',
    
    'accpdel' => 'You are about deleting an accplan.\nDo you really want to delete this accplan?',
    
    'recfund_text' => 'You are about receptioning from a till.\nDo you really want to reception from this till?',
    'emisfund_text' => 'You are about replenishing a till.\nDo you really want to replenish this till?',
    'repfund_text' => 'You are about replenishing a till.\nDo you really want to replenish this till?',
    'regulcash_text' => 'You are about regularising a till.\nDo you really want to regularise this till?',
    'brpedit_text' => 'You are about updating a branch parameter.\nDo you really want to update this branch parameter?',
    
    'memsaveerror_text' => 'The difference must equal to zero',
    'memsave_text' => 'You are about creating a ' . $member . '\nDo you really want to create this ' . $member . '?',
    'memreg_text' => 'You are about registering a ' . $member . '\nDo you really want to register this ' . $member . '?',
    
    'monexc_text' => 'You are about exchanging money.\nDo you really want to exchange this money?',
    
    'cashfrbank_text' => 'You are about passing a transaction.\nDo you really want to pass this transaction?',
    'cashtobank_text' => 'You are about passing a transaction.\nDo you really want to pass this transaction?',
    'ocin_text' => 'You are about passing a transaction.\nDo you really want to pass this transaction?',
    'ocout_text' => 'You are about passing a transaction.\nDo you really want to passthis transaction?',
    'cin_text' => 'You are about passing a transaction.\nDo you really want to passthis transaction?',
    
    'cash_save_text' => 'You are about creating a Till. \nDo you really want to create this till?',
    'cash_edit_text' => 'You are about updating a Till. \nDo you really want to update this till?',
    'cash_del_text' => 'You are about deleting a Till. \nDo you really want to delete this till?',

    'userfree' => 'You are about unblocking a user.\nDo you really want to unblock this user?',
    'userblock' => 'You are about blocking a user.\nDo you really want to block this user?',
    'userres_text' => 'You are about updating a user.\nDo you really want to update this user?',
    'userblun_text' => 'You are about blocking a user.\nDo you really want to block this user?',
    
    'logout_text' => 'You are about signing out.\nDo you really want to sign out?',
    
    'repfunderror_text' => 'Please input the amount you want to save',
    'cinerror_text' => 'Please select a customer and perform an operation',
    'monexcerror_text' => 'Please perform an operation',
    'memregerror_text' => 'An error occurred. Please try filling this form again',
    'couterror_text' => 'Please perform an operation',

    'importup_text'=>'You are about upload data to migrate. \nDo you really want to upload these data?',
    'importsave_text'=>'You are about saving data to migrate. \nDo you really want to save these data?',
    'itemsave_text'=>'You are about creating an item. \nDo you really want to create this item?',
    'itemedit_text'=>'You are about updating an item.\nDo you really want to update this item?',
    'itemdel_text'=>'You are about deleting an item.\nDo you really want to delete this item?',

    'itemcatsave_text'=>'You are about creating an item category. \nDo you really want to create this item category?',
    'itemcatedit_text'=>'You are about updating an item category.\nDo you really want to update this item category?',
    'itemcatdel_text'=>'You are about deleting an item category.\nDo you really want to delete this item category?',
    

    'clientsave_text'=>'You are about creating an item. \nDo you really want to create this item?',
    'clientedit_text'=>'You are about updating an item.\nDo you really want to update this item?',
    'clientdel_text'=>'You are about deleting an item.\nDo you really want to delete this item?',
    'ocinerror_text' => 'impossible To save this operation',
    'clientcatsave_text'=>'You are about creating an client category. \nDo you really want to create this client category?',
    'clientcatedit_text'=>'You are about updating an client category.\nDo you really want to update this client category?',
    'clientcatdel_text'=>'You are about deleting an client category.\nDo you really want to delete this client category?',

    'saleprice_text'=>'Price out of range',

    'yes' => 'Yes',
    'no' => 'No',
    'withdraw_of'=>'A withdrawal of ',
    'has_init'=>' has initialised by ',
    'to_mcash'=>' to your Mcash Account, enter your password to validate or click cancel to abort'
];
