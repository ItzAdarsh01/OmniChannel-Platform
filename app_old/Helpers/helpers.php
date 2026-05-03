<?php 
use Illuminate\Support\Facades\DB;
// app/Helpers/helpers.php

    if (!function_exists('image_url')) {
        /**
         * Get the URL for a complaint image.
         *
         * @param  string  $imageName
         * @return string
         */
        function image_url($imageName)
        {
            return asset('storage/complaints/' . $imageName);
        }
    }

    if (!function_exists('userDeatils')) {
        /**
         * Get the URL for a complaint image.
         *
         * @param  string  $imageName
         * @return string
         */
        function userDeatils($userID)
        {
            $user = DB::table('users')->where('id', $userID)->first();

            return $user ? $user->name : null;
            
        }
    }

    if (!function_exists('complaintHistory')) {
        /**
         * Get the URL for a complaint image.
         *
         * @param  string  $imageName
         * @return string
         */
        function complaintHistory($complaintID)
        {
            //dd($complaintID);
            $complaint_history = DB::table('complaint_history_detail')->where('complain_no', $complaintID)->get();
          //  dd($complaint_history);
           return $complaint_history->isEmpty() ? null : json_encode($complaint_history);
            
        }
    }

    if (!function_exists('generateNumericUUID')) {
        /**
         * Get the URL for a complaint image.
         *
         * @param  string  $imageName
         * @return string
         */
        function generateNumericUUID($length = 14)
        {
            $uuid = Str::uuid(); 
            $numericUuid = preg_replace('/[^0-9]/', '', $uuid); 
            $finalUUID = 'CMP'.date('Ys').''.$numericUuid;
            return substr($finalUUID, 0, $length);
        }
    }
    if (!function_exists('complaintStatus')) {
        /**
         * Get the URL for a complaint image.
         *
         * @param  string  $imageName
         * @return string
         */
        function complaintStatus($status)
        {
            if($status == 1) {
                $backgroundColor = '#F08080';
                $textName = 'Open';
                $textColor = 'white';
             } elseif($status == 2) {
                $backgroundColor = '#F0E68C';
                $textName = 'Pending';
                $textColor = 'black';
                
             } elseif($status == 3) {
                $backgroundColor = '#90EE90';
                $textName = 'Resolved';
                $textColor = 'black';
             } elseif($status == 4) {
                $backgroundColor = '#1cc88a';
                $textName = 'Closed';
                $textColor = 'black';
             }else{
                $backgroundColor = '#8e8c7d';
                $textName = 'Cancel';
                $textColor = 'black';
            }
            return [
                'backgroundColor' => $backgroundColor,
                'textColor' => $textColor,
                'textName' => $textName
            ];
        }

    }
   
    if (!function_exists('formatDateTimeToDMY')) {
        /**
         * Convert any date format to dd-mm-yyyy HH:MM:SS.
         *
         * @param  string  $dateTime
         * @return string|null
         */
        function formatDateTimeToDMY($dateTime)
        {
            if (!$dateTime) {
                return null;
            }
    
            try {
                return \Carbon\Carbon::parse($dateTime)->format('d-m-Y H:i:s');
            } catch (\Exception $e) {
                return null; // Return null if the format is invalid
            }
        }
    }

    if (!function_exists('checkAssigned')) {
        /**
         * Get the URL for a complaint image.
         *
         * @param  string  $imageName
         * @return string
         */
        function checkAssigned($complaintID)
        {
            $checkAssigned = DB::table('complaint_history_detail')->where('complain_no', $complaintID)->count();

            return $checkAssigned ? $checkAssigned : 0;
            
        }
    }

    if (!function_exists('checkClosed')) {
    /**
     * Check if a complaint is closed (complain_status = 4).
     *
     * @param  string|int  $complaintID
     * @return int  1 if closed, 0 if not
     */
    function checkClosed($complaintID)
    {
        $checkClosed = DB::table('complaint_master')
            ->where('complain_no', $complaintID)
            ->where('complain_status', 4)
            ->exists();

        return $checkClosed ? 1 : 0;
    }
}


    if (!function_exists('sdoDeatils')) {
        /**
         * Get the URL for a complaint image.
         *
         * @param  string  $imageName
         * @return string
         */
        function sdoDeatils($sdoCode)
        {
            $user = DB::table('location_master_updated')->where('sdo_code', $sdoCode)->first();

            return $user ? $user->sdo_name : null;
            
        }
    }
    if (!function_exists('followUpAttempt')) {
        /**
         * Get the URL for a complaint image.
         *
         * @param  string  $imageName
         * @return string
         */
        function followUpAttempt($pid)
        {
            $attempt = DB::table('follow_up_attempt')->where('complaint_master_pid', $pid)->first();

            return $attempt ? $attempt->follow_up_attempt : null;
            
        }
}
    if (!function_exists('sdoName')) {
        /**
         * Get the URL for a complaint image.
         *
         * @param  string  $imageName
         * @return string
         */
        function sdoName($co_code,$do_code,$sdo_code)
        {
            $attempt = DB::table('location_master')
                            ->where('co_code', $co_code)
                            ->where('do_code', $do_code)
                            ->where('sdo_code', $sdo_code)
                            ->first();
            return $attempt ? $attempt : null;
        }
    }
    if (!function_exists('typeofComplaint')) {
        /**
         * Get the URL for a complaint image.
         *
         * @param  string  $imageName
         * @return string
         */
        function typeofComplaint($typeofComplaint)
        {
            $attempt = null;

            if (!empty($typeofComplaint)) {
                $record = DB::table('type_of_complaint')
                            ->where('id', $typeofComplaint)
                            ->first();
            
                $attempt = $record->name_en ?? 'N/A';
            }
            return $attempt;
        }

        if (!function_exists('frtMobileNumber')) {
        /**
         * Get the URL for a complaint image.
         *
         * @param  string  $imageName
         * @return string
         */
        function frtMobileNumber($frtname)
        {
            $user = DB::table('users')->where('name', $frtname)->first();
            return $user ? $user->mobile_no : null;
        }
    }

    }
    