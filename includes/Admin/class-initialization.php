<?php
/** Explicit, resumable setup coordination. No migrations or compensating writes.
 * @license GPL-3.0-or-later
 */
namespace Papijo\H5PThemerWordPress\Admin;

final class Initialization {
    private $services;
    public function __construct($state, $profile, $theme) {
        $this->services = array('state'=>$state, 'profile'=>$profile, 'theme'=>$theme);
    }
    private function call($key, $method) {
        try {
            $result = $this->services[$key]->$method();
            if (!is_array($result) || !is_string($result['state'] ?? null)) { throw new \RuntimeException(); }
            return array('state'=>$result['state'], 'errors'=>(array)($result['errors'] ?? array()), 'outcome'=>$result['outcome'] ?? 'not_attempted');
        } catch (\Throwable $error) { return array('state'=>'unavailable','errors'=>array(),'outcome'=>'unknown'); }
    }
    public function status() {
        $parts = array();
        foreach ($this->services as $key=>$service) {
            $parts[$key] = $key === 'theme' && $parts['state']['state'] !== 'ready'
                ? array('state'=>'pending','errors'=>array(),'outcome'=>'not_attempted') : $this->call($key, 'status');
        }
        $safe = true; $ready = true;
        foreach ($parts as $part) {
            $safe = $safe && in_array($part['state'], array('ready','absent','pending'), true) && !$part['errors'] && $part['outcome'] !== 'unknown';
            $ready = $ready && $part['state'] === 'ready' && !$part['errors'] && $part['outcome'] !== 'unknown';
        }
        return array('parts'=>$parts, 'safe'=>$safe, 'ready'=>$ready);
    }
    public function initialize() {
        $status = $this->status();
        if (!$status['safe']) {
            foreach ($status['parts'] as $key=>$part) {
                if (!in_array($part['state'], array('ready','absent','pending'), true) || $part['errors'] || $part['outcome'] === 'unknown') {
                    return array('result'=>'blocked','status'=>$status,'feedback'=>array('component'=>$key,'code'=>$part['errors'][0] ?? ''));
                }
            }
        }
        foreach ($this->services as $key=>$service) {
            // Reinspect immediately before each possible write, including explicit retries.
            $part = $this->call($key, 'status');
            if ($part['state'] === 'absent' && !$part['errors'] && $part['outcome'] !== 'unknown') {
                $part = $this->call($key, $key === 'theme' ? 'initialize' : 'ensure_installed');
            }
            if (!in_array($part['state'], array('ready','initialized'), true) || $part['errors'] || $part['outcome'] === 'unknown') {
                return array('result'=>$part['outcome'] === 'unknown' || $part['state'] === 'unknown' ? 'unknown' : 'failed', 'status'=>$this->status(), 'feedback'=>array('component'=>$key,'code'=>$part['errors'][0] ?? ''));
            }
        }
        $status = $this->status();
        return array('result'=>$status['ready'] ? 'ready' : 'incomplete', 'status'=>$status);
    }
}
