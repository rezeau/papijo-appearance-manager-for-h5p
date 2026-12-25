<?php
/** Page-only setup form and authorization boundary. @license GPL-3.0-or-later */
namespace Papijo\H5PThemerWordPress\Admin;

final class Initialization_Panel {
    const NONCE = 'pjh5pwp_initialize_appearance';
    /** Closed component/code pairs for display hints only. Never return arbitrary input. */
    public static function feedback($component, $code) {
        $codes = array(
            'state'=>'owned_state_legacy_unsupported owned_state_legacy_unverified owned_state_engine_unsupported owned_state_schema_unsupported owned_state_key_unsupported owned_state_version_unsupported malformed_storage role_state_invalid owned_state_installation_unknown owned_state_installation_failed owned_state_metadata_unavailable owned_state_environment_unsupported owned_state_innodb_unavailable owned_state_installation_required storage_environment_unsupported storage_read_failed',
            'profile'=>'profile_engine_unsupported profile_schema_unsupported profile_schema_version_unsupported profile_installation_required profile_metadata_unavailable profile_database_failed profile_environment_unsupported profile_innodb_unavailable profile_installation_denied profile_installation_failed profile_installation_unknown profile_installation_verification_failed profile_storage_unavailable',
            'theme'=>'storage_read_failed storage_write_failed storage_write_unknown storage_conflict malformed_storage newer_storage_schema unsupported_storage_schema storage_environment_unsupported owned_state_legacy_unsupported owned_state_schema_unsupported owned_state_engine_unsupported owned_state_version_unsupported owned_state_installation_required'
        );
        return is_string($component) && isset($codes[$component]) && is_string($code) && ($code === '' || in_array($code,explode(' ',$codes[$component]),true)) ? array('component'=>$component,'code'=>$code) : array();
    }
    private static function kind($code) {
        if (in_array($code,array('malformed_storage','role_state_invalid'),true)) { return 'invalid'; }
        if (in_array($code,array('owned_state_legacy_unsupported','owned_state_engine_unsupported','owned_state_schema_unsupported','owned_state_key_unsupported','owned_state_version_unsupported','profile_engine_unsupported','profile_schema_unsupported','profile_schema_version_unsupported','newer_storage_schema','unsupported_storage_schema'),true)) { return 'incompatible'; }
        return $code === 'storage_conflict' ? 'temporary' : 'verify';
    }
    public static function status_label($component, $part) {
        $kind = $part['state'] === 'unknown' || ($part['outcome'] ?? '') === 'unknown' ? 'verify' : self::kind($part['errors'][0] ?? '');
        $labels = array('invalid'=>__('Invalid stored data','papijo-appearance-manager-for-h5p'),'incompatible'=>__('Incompatible','papijo-appearance-manager-for-h5p'),'temporary'=>__('Temporarily unavailable','papijo-appearance-manager-for-h5p'),'verify'=>__('Unable to verify','papijo-appearance-manager-for-h5p'));
        return $labels[$kind];
    }
    public static function guidance($component, $code, $unknown = false) {
        $kind = $unknown ? 'verify' : self::kind($code);
        if (!$unknown && $code === 'owned_state_legacy_unsupported') { return __('Existing settings belong to an older installation. This version cannot transfer them automatically. Please contact your site administrator or plugin support for assistance.','papijo-appearance-manager-for-h5p'); }
        if ($kind === 'incompatible') {
            $messages = array(
                'state'=>__('Existing State storage cannot be used by this version of Appearance Manager. Please contact your site administrator or plugin support for assistance.','papijo-appearance-manager-for-h5p'),
                'profile'=>__('Existing Profile storage cannot be used by this version of Appearance Manager. User appearance preferences are currently unavailable. Please contact your site administrator or plugin support for assistance.','papijo-appearance-manager-for-h5p'),
                'theme'=>__('Existing Theme storage cannot be used by this version of Appearance Manager. Please contact your site administrator or plugin support for assistance.','papijo-appearance-manager-for-h5p'));
            return $messages[$component];
        }
        if ($kind === 'invalid') {
            return $code === 'role_state_invalid' ? __('Existing role permission data cannot be read correctly. Please contact your site administrator or plugin support for assistance. No automatic repair or reset has been attempted.','papijo-appearance-manager-for-h5p') : __('Existing Theme data cannot be read correctly. Please contact your site administrator or plugin support for assistance. No automatic repair or reset has been attempted.','papijo-appearance-manager-for-h5p');
        }
        if ($kind === 'temporary') { return __('The Theme library changed during setup. Reload this page to check its current status before retrying.','papijo-appearance-manager-for-h5p'); }
        if ($unknown || strpos($code,'unknown') !== false || $code === 'profile_installation_verification_failed') { return __('The setup result could not be confirmed. Reload this page before trying again. If the component is Ready, no retry is needed. If it remains unavailable, contact your hosting provider.','papijo-appearance-manager-for-h5p'); }
        $messages = array(
            'state'=>__('State storage could not be checked or set up. Reload this page. Retry only when a setup button is available. If the problem continues, ask your hosting provider to check database access, permissions and storage requirements.','papijo-appearance-manager-for-h5p'),
            'profile'=>__('Profile storage could not be checked or set up. User appearance preferences are currently unavailable. Reload this page. Retry only when a setup button is available. If the problem continues, ask your hosting provider to check database access, permissions and storage requirements.','papijo-appearance-manager-for-h5p'),
            'theme'=>__('The Theme library could not be checked or set up. Reload this page. Retry only when a setup button is available. If the problem continues, ask your hosting provider to check database access and permissions.','papijo-appearance-manager-for-h5p'));
        return $messages[$component];
    }
    public static function submit($post, Initialization $setup, &$feedback = null) {
        $feedback = array();
        // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Exact fail-closed POST method gate; the accepted server-metadata literal is slash-invariant. Capability, complete-form and nonce checks separately authorize writes.
        if (!Admin_Service::allowed() || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { return 'blocked'; }
        if (!is_array($post) || count($post) !== 3 || array_diff(array('pjh5pwp_op','setup_nonce','setup_complete'), array_keys($post)) ||
            ($post['pjh5pwp_op'] ?? null) !== 'initialize_appearance' || ($post['setup_complete'] ?? null) !== '1' ||
            !is_string($post['setup_nonce'] ?? null) || strlen($post['setup_nonce']) > 256) { return 'request'; }
        $nonce = sanitize_text_field($post['setup_nonce']);
        if ($nonce !== $post['setup_nonce'] || !wp_verify_nonce($nonce, self::NONCE)) { return 'request'; }
        if (\Papijo\H5PThemerWordPress\Storage\Database_Eligibility::reason() !== '') { return 'blocked'; }
        $result = $setup->initialize();
        $feedback = self::feedback($result['feedback']['component'] ?? null, $result['feedback']['code'] ?? null);
        return $result['result'];
    }
    public static function render($status, $url, $attempt = '', $feedback = array()) {
        $t = static function($text) { return esc_html($text); };
        $messages = array(
            'request'=>__('This setup request could not be verified. Reload the page and try again. If the problem continues, sign in again.', 'papijo-appearance-manager-for-h5p'),
            'ready'=>__('Appearance Manager initialized.', 'papijo-appearance-manager-for-h5p'),
            'incomplete'=>__('Setup is not complete. Review the component guidance below.', 'papijo-appearance-manager-for-h5p'),
            'failed'=>__('Setup did not complete. Review the component guidance below.', 'papijo-appearance-manager-for-h5p'),
            'unknown'=>__('The initialization result could not be confirmed. Reload to check storage before retrying.', 'papijo-appearance-manager-for-h5p'),
            'blocked'=>__('Setup needs attention. Review the component guidance below.', 'papijo-appearance-manager-for-h5p'),
        );
        $html = '<section class="pjh5pwp-setup">';
        if ($status['ready']) { return $html.'<p>'.$t($messages['ready']).'</p><details><summary>'.$t(__('Storage status','papijo-appearance-manager-for-h5p')).'</summary><p>'.$t(__('State storage: Ready','papijo-appearance-manager-for-h5p')).'</p><p>'.$t(__('Profile storage: Ready','papijo-appearance-manager-for-h5p')).'</p><p>'.$t(__('Theme library: Ready','papijo-appearance-manager-for-h5p')).'</p></details></section>'; }
        $html .= '<h2>'.$t(__('Appearance Manager setup', 'papijo-appearance-manager-for-h5p')).'</h2>';
        if ($attempt === 'request') { $html .= '<p role="alert">'.$t($messages['request']).'</p>'; }
        if (!$status['safe']) { $html .= '<p role="alert">'.$t($messages['blocked']).'</p>'; }
        elseif (isset($messages[$attempt]) && !in_array($attempt,array('ready','request'),true) && !($attempt === 'unknown' && $feedback)) { $html .= '<p role="status">'.$t($messages[$attempt]).'</p>'; }
        $labels = array('state'=>__('State storage','papijo-appearance-manager-for-h5p'), 'profile'=>__('Profile storage','papijo-appearance-manager-for-h5p'), 'theme'=>__('Theme library','papijo-appearance-manager-for-h5p'));
        $states = array('ready'=>__('Ready','papijo-appearance-manager-for-h5p'), 'absent'=>__('Not initialized','papijo-appearance-manager-for-h5p'), 'pending'=>__('Waiting for State storage','papijo-appearance-manager-for-h5p'));
        $partial = false; $shown = array();
        foreach ($status['parts'] as $key=>$part) {
            $partial = $partial || $part['state'] === 'ready';
            $html .= '<p><strong>'.$t($labels[$key]).':</strong> '.$t($states[$part['state']] ?? self::status_label($key, $part)).'</p>';
            if (!in_array($part['state'], array('ready','absent','pending'), true)) {
                $message = self::guidance($key, $part['errors'][0] ?? '', $part['state'] === 'unknown' || ($part['outcome'] ?? '') === 'unknown');
                $shown[] = $message; $html .= '<p>'.$t($message).'</p>';
            }

        }
        $feedback = self::feedback($feedback['component'] ?? null, $feedback['code'] ?? null);
        if ($feedback && in_array($attempt,array('failed','unknown','blocked','incomplete'),true)) {
            $key = $feedback['component']; $part = $status['parts'][$key];
            // Historical hints cannot override current readiness, status labels or retry eligibility.
            if ($part['state'] !== 'ready' && !in_array(self::guidance($key,$feedback['code'],$attempt === 'unknown'), $shown, true)) {
                $html .= '<p>'.$t($labels[$key]).': '.$t(self::guidance($key, $feedback['code'], $attempt === 'unknown')).'</p>';
            }
        }
        if ($status['safe']) {
            if ($partial) { $html .= '<p>'.$t(__('Setup is partially complete. Components marked Ready will be kept.', 'papijo-appearance-manager-for-h5p')).'</p>'; }
            $label = in_array($attempt,array('failed','unknown','incomplete','blocked','request'),true) ? __('Retry initialization','papijo-appearance-manager-for-h5p') : ($partial ? __('Complete initialization','papijo-appearance-manager-for-h5p') : __('Initialize Appearance Manager','papijo-appearance-manager-for-h5p'));
            $html .= '<form method="post" action="'.esc_url($url).'"><input type="hidden" name="pjh5pwp_op" value="initialize_appearance"><input type="hidden" name="setup_nonce" value="'.esc_attr(wp_create_nonce(self::NONCE)).'"><input type="hidden" name="setup_complete" value="1"><p><button class="button button-primary">'.$t($label).'</button></p></form>';
        }
        return $html.'</section>';
    }
}
