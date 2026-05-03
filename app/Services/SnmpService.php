<?php

namespace App\Services;

class SnmpService
{
    public function get($host, $community, $oid)
    {
        try {
            $result = @snmpget($host, $community, $oid); // @ to suppress PHP warning
            if ($result === false) {
                return 'No response';
            }
            return $result;
        } catch (\Exception $e) {
            return 'No response';
        }
    }

    public function walk($host, $community, $oid)
    {
        try {
            $result = @snmpwalk($host, $community, $oid);
            if ($result === false) {
                return ['No response'];
            }
            return $result;
        } catch (\Exception $e) {
            return ['No response'];
        }
    }
}
