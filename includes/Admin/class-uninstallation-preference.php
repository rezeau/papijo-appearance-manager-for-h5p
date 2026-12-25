<?php
/** Independent uninstall preference; no cleanup or lifecycle writes. @license GPL-3.0-or-later */
namespace Papijo\H5PThemerWordPress\Admin;

final class Uninstallation_Preference {
    const OPTION = 'pjh5pwp_delete_data_on_uninstall';

    public function enabled() {
        try { return !is_multisite() && get_option(self::OPTION, false) === '1'; }
        catch (\Throwable $error) { return false; }
    }

    public function submit($post) {
        if (is_multisite() || !current_user_can('manage_options')) { return 'forbidden'; }
        // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Exact fail-closed POST method gate; the accepted server-metadata literal is slash-invariant. Capability, complete-form and nonce checks separately authorize writes.
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { return 'invalid_submission'; }
        if (!is_array($post) || count($post) !== 4 ||
            array_diff(array('pjh5pwp_op', 'uninstallation_nonce', 'delete_data', 'uninstallation_complete'), array_keys($post)) ||
            ($post['pjh5pwp_op'] ?? null) !== 'uninstallation_preference' ||
            ($post['uninstallation_complete'] ?? null) !== '1' ||
            !is_string($post['uninstallation_nonce'] ?? null) ||
            !in_array($post['delete_data'] ?? null, array('0', '1'), true)) { return 'invalid_submission'; }
        $nonce = sanitize_text_field($post['uninstallation_nonce']);
        if ($nonce !== $post['uninstallation_nonce'] || !wp_verify_nonce($nonce, 'pjh5pwp_uninstallation_preference')) { return 'invalid_nonce'; }
        try {
            // Write the canonical value even when an existing malformed value reads disabled.
            // Passing false also keeps an existing changed option out of autoload.
            $next = $post['delete_data'];
            $saved = update_option(self::OPTION, $next, false);
            return ($saved || get_option(self::OPTION, null) === $next) ? 'saved' : 'save_failed';
        } catch (\Throwable $error) { return 'save_failed'; }
    }

    public function render($url, $result = '') {
        if (is_multisite() || !current_user_can('manage_options')) { return ''; }
        $html = '<section class="pjh5pwp-admin"><h2>' . esc_html__('Uninstallation', 'papijo-appearance-manager-for-h5p') . '</h2>';
        if ($result === 'saved') {
            $html .= '<div class="notice notice-success is-dismissible" role="status"><p>' . esc_html__('Uninstallation preference saved.', 'papijo-appearance-manager-for-h5p') . '</p></div>';
        } elseif ($result !== '') {
            $html .= '<div class="notice notice-error" role="alert"><p>' . esc_html__('Uninstallation preference was not confirmed saved. Reload and review.', 'papijo-appearance-manager-for-h5p') . '</p></div>';
        }
        return $html . '<form method="post" action="' . esc_url($url) . '">' .
            '<input type="hidden" name="pjh5pwp_op" value="uninstallation_preference">' .
            '<input type="hidden" name="uninstallation_nonce" value="' . esc_attr(wp_create_nonce('pjh5pwp_uninstallation_preference')) . '">' .
            '<input type="hidden" name="delete_data" value="0"><label><input type="checkbox" name="delete_data" value="1"' . ($this->enabled() ? ' checked' : '') . '> ' . esc_html__('Delete all Appearance Manager data when uninstalling the plugin', 'papijo-appearance-manager-for-h5p') . '</label>' .
            '<p>' . esc_html__('By default, your settings, custom Themes and user preferences are preserved when you delete the plugin.', 'papijo-appearance-manager-for-h5p') . '</p>' .
            '<p><strong>' . esc_html__('Warning: enabling this option will permanently delete all Appearance Manager database data when the plugin is deleted. This cannot be undone.', 'papijo-appearance-manager-for-h5p') . '</strong></p>' .
            '<p>' . esc_html__("Deactivation and updates preserve your data. H5P content, libraries and results are unaffected. Anonymous visitors' browser preferences are not deleted.", 'papijo-appearance-manager-for-h5p') . '</p>' .
            '<input type="hidden" name="uninstallation_complete" value="1"><p><button class="button button-primary">' . esc_html__('Save Changes', 'papijo-appearance-manager-for-h5p') . '</button></p></form></section>';
    }
}
