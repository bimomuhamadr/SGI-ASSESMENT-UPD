<?php

use Illuminate\Support\Str;
use \Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use \App\Models\User;

 
if (!function_exists('isValidDate')) {
  /**
   * check date format
   *
   * @param string
   * string to be check
   *
   * @return boolean 
   *
   * */
  function isValidDate($date, $empty = true)
  {
    if($empty && $date == null){
      return true;
    }
    else
    { 
    return preg_match("([12]\d{3}-(0[1-9]|1[0-2])-(0[1-9]|[12]\d|3[01]) ([01][0-9]|2[0-3]):[0-5]\d)", trim($date) );
    }
  }

} 

if (! function_exists('myencrypt')) {
  function myencrypt($val)
  {
      return Crypt::encryptString($val);
  }
}

if (! function_exists('mydecrypt')) {
  function mydecrypt($val)
  { 
    try {
      $decrypted = Crypt::decryptString($val);
      return $decrypted;
    } catch (\Illuminate\Contracts\Encryption\DecryptException $e) { 
      return null;
    }
  }
}


if (! function_exists('csvFormat')) {
  function csvFormat($val)
  { 
    try {
      if(Str::contains($val, '"')) {
        $val = str_replace('"', "''", $val);
      }

      if(Str::contains($val, ',')) {
        $val = '"'.$val.'"';
      }
      return $val;
    } catch (\Exception $e) { 
      return $val;
    }
  }
}

if (! function_exists('sqlDateTime')) {
  function sqlDateTime($date, $time = null)
  { 
    try {
      $out = null;
      if($date) {
        $out = $date;
      }

      if($out == '1900-01-00') {
        $out = Carbon::now()->parse("Y-m-d");
      }
      
      if($out == '1900-01-01') {
        $out = Carbon::now()->parse("Y-m-d");
      }
      
      if(!empty($date) && !empty($time)) {
        $out = $out. " " . $time.":00"; 
      } else if(!empty($date) && empty($time)) {
        $out = $out. " 00:00:00";
      } 
      if($out) {
        return substr( $out,0,19);
      } else {
        return null;
      }
      
    } catch (\Exception $e) { 
      return null;
    }
  }
}

if(! function_exists('isPlateNo')) {
  function isPlateNo($plate_no) { 
    $pattern = "/^([A-Z]{1,3})(\s|-)*([1-9][0-9]{0,3})(\s|-)*([A-Z]{0,3}|[1-9][0-9]{1,2})$/i";

    $plate_no = trim($plate_no);
    $plate_no = str_replace(" ", "", $plate_no);
    if (preg_match($pattern, $plate_no)) {
      #return trim(strtoupper(preg_replace($pattern, '$1-$3', $plate_no)));
      return $plate_no;
    }
    return null;
  }
}

if(! function_exists('addLogUpdateRecord')) {
  function addLogUpdateRecord(Model $model, $user = "sys", $reference = null) { 

        if( empty($model->id)) { 
            return;
        }  
         
        $tt = new \App\TrackTrace();
        
        foreach(\Arr::except($model->toArray(), ["created_by", "updated_by", "created_at", "updated_at", "process_stamp"]) as $key => $val)
        {   
            if($model->isDirty($key)) {  
                $tt->$key =   [ $model->getOriginal($key), $model[$key] ];
            }
        }
 
        if($model->isDirty()) { 
            $uActivity = new \App\UserActivity();
            $uActivity->model = get_class($model);
            $uActivity->model_id = $model->id; 
            $uActivity->reference = $reference;
            $uActivity->act_descr = $tt;
            $uActivity->username = $user;
            $uActivity->updated_by = $user;
            $uActivity->ip_address = "127.0.0.1";
            $uActivity->act_type = "UPDATE";
            $uActivity->act_params = $tt; 
            $uActivity->act_descr =  "Update ".get_class($model)." ". $model->id?:"0"; 

            $uActivity->save(); 
        }
        
  }
}

if(! function_exists('addLogDeleteRecord')) {
  function addLogDeleteRecord(Model $model, $user = "sys", $reference = null) { 

        if( empty($model->id)) { 
            return;
        }  
         
        $tt = new \App\TrackTrace();
        
        foreach(\Arr::except($model->toArray(), ["created_by", "updated_by", "created_at", "updated_at", "process_stamp"]) as $key => $val)
        {   
            if( true ) {  
                $tt->$key =  $model[$key];
            }
        } 

        if(true) { 
            $uActivity = new \App\UserActivity();
            $uActivity->model = get_class($model);
            $uActivity->model_id = $model->id; 
            $uActivity->reference = $reference;
            $uActivity->act_descr = $tt;
            $uActivity->username = $user;
            $uActivity->updated_by = $user;
            $uActivity->ip_address = "127.0.0.1";
            $uActivity->act_type = "DELETE";
            $uActivity->act_params = $tt; 
            $uActivity->act_descr =  "Update ".get_class($model)." ". $model->id?:"0"; 

            $uActivity->save(); 
        }
        
  }
}

if( !function_exists('getUserRoles')) {
  function getUserRoles($id = 0) {
    $roles = collect();

    if(Auth::user() && $id == 0) {
      $userRoles = Auth::user()->roles; 
      $userRoles = json_decode($userRoles); 
      $roles = collect($userRoles->roles); 
    }  

    if(Auth::user() && $id != 0) {
      $user  = User::find($id);
      $userRoles = $user->roles; 
      $userRoles = json_decode($userRoles); 
      $roles = collect($userRoles->roles); 
    } 
    
    return $roles;
  }
}

if (! function_exists('isWeakPassword')) {
	function isWeakPassword($password)
  {
    $isWeakPassword = false;
 
  	$weakPasswds = \App\GenericConfig::weakPassword()->get()->pluck("sys_value"); 

    foreach($weakPasswds as $k => $passwd) {
      if( Hash::check($password, Hash::make($passwd) ) ){
        $isWeakPassword = true;
        break;
      } 
    }
     
    return $isWeakPassword;
  } 
}

if (!function_exists('hasRoles')) {
  function hasRoles($_roleToCheck)
  {
      $hasRoles = false;

      $userRoles = Auth::user()->roles; 
      // $userRoles = json_decode($userRoles); 
      $userRoles = collect($userRoles);

      foreach ($userRoles as $role) {
          if ($userRoles->contains($role)) {
              $hasRoles = true;
              break;
          }
      }

      return $hasRoles;
  }
}