<?php

namespace NextDevIT\NditDashboard\Http\Controllers;

use NextDevIT\NditDashboard\Support\DashboardColors;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class SystemSettingsController extends BaseController {
    public function index() {
        $settings = $this->gatherSettings();

        return view('ndit-dashboard::settings.system', $this->getViewData([
            'settings' => $settings,
        ]));
    }

    public function update(Request $request): JsonResponse {
        abort_unless($request->ajax() && $request->wantsJson(), 403);

        $validated = $request->validate([
            'NDIT_DASHBOARD_APP_NAME' => 'nullable|string|max:255',
            'NDIT_DASHBOARD_LOGO_HEIGHT' => 'nullable|string|max:20',
            'NDIT_DASHBOARD_SIDEBAR_BG' => 'nullable|string|max:50',
            'NDIT_DASHBOARD_SIDEBAR_TEXT' => 'nullable|string|max:50',
            'NDIT_DASHBOARD_SIDEBAR_PRIMARY' => 'nullable|string|max:50',
            'NDIT_DASHBOARD_SIDEBAR_ACCENT' => 'nullable|string|max:50',
            'NDIT_DASHBOARD_SIDEBAR_ACCENT_FOREGROUND' => 'nullable|string|max:50',
            'NDIT_DASHBOARD_SIDEBAR_HEADER_BORDER' => 'nullable|string|max:50',
            'NDIT_DASHBOARD_SIDEBAR_ACCORDION_COMPACT' => 'nullable|boolean',
            'NDIT_DASHBOARD_SIDEBAR_ACCORDION_OPEN_SECTIONS' => 'nullable|integer|min:0|max:50',
            'NDIT_DASHBOARD_SIDEBAR_LOGO' => 'nullable|string|max:500',
            'NDIT_DASHBOARD_COLLAPSIBLE_SIDEBAR' => 'nullable|boolean',
            'NDIT_DASHBOARD_DISABLE_EXAMPLES' => 'nullable|boolean',
            'NDIT_DASHBOARD_ENABLE_INVITATION' => 'nullable|boolean',
            'NDIT_DASHBOARD_ENABLE_AUDIT_LOGS' => 'nullable|boolean',
            'NDIT_DASHBOARD_SHOW_ROLES_MENU' => 'nullable|boolean',
            'NDIT_DASHBOARD_SHOW_PRIVILEGES_MENU' => 'nullable|boolean',
            'NDIT_DASHBOARD_SHOW_RESOURCES_MENU' => 'nullable|boolean',
            'NDIT_DASHBOARD_ENABLE_PROFILE_PHOTO' => 'nullable|boolean',
            'NDIT_DASHBOARD_ENABLE_GRAVATAR' => 'nullable|boolean',
            'NDIT_DASHBOARD_NOTIFICATION_STYLE' => 'nullable|in:legacy,toast',
            'NDIT_DASHBOARD_TOAST_POSITION' => 'nullable|in:top-right,bottom-right',
            'NDIT_DASHBOARD_ADMIN_BAR_ENABLED' => 'nullable|boolean',
            'NDIT_DASHBOARD_ADMIN_BAR_MESSAGE' => 'nullable|string|max:500',
            'NDIT_DASHBOARD_ADMIN_BAR_BG_COLOR' => 'nullable|string|max:50',
            'NDIT_DASHBOARD_ADMIN_BAR_TEXT_COLOR' => 'nullable|string|max:50',
            'NDIT_DASHBOARD_ADMIN_BAR_ALIGN' => 'nullable|in:left,center,right',
            'NDIT_DASHBOARD_ADMIN_BAR_HEIGHT' => 'nullable|string|max:20',

            'NDIT_CACHE_ENABLED' => 'nullable|boolean',
            'NDIT_CACHE_TTL' => 'nullable|integer|min:0|max:86400',
            'NDIT_CACHE_STORE' => 'nullable|string|max:50',
            'DEFAULT_ROLE_SLUG' => 'nullable|string|max:100',
            'DELETE_PREVIOUS_ACCESS_TOKENS_ON_LOGIN' => 'nullable|boolean',
            'NDIT_DISABLE_API' => 'nullable|boolean',
            'NDIT_DISABLE_COMMANDS' => 'nullable|boolean',
            'NDIT_ROUTE_PREFIX' => 'nullable|string|max:50',
            'NDIT_AUDIT_ENABLED' => 'nullable|boolean',
            'NDIT_AUDIT_RETENTION_DAYS' => 'nullable|integer|min:1|max:3650',
            'NDIT_LOGIN_PASSWORD_MIN_LENGTH' => 'nullable|integer|min:4|max:100',
            'NDIT_LOGIN_PASSWORD_MAX_LENGTH' => 'nullable|integer|min:0|max:500',
            'NDIT_LOGIN_PASSWORD_REQUIRE_CONFIRMATION' => 'nullable|boolean',
            'NDIT_LOGIN_PASSWORD_DISALLOW_USER_INFO' => 'nullable|boolean',
            'NDIT_LOGIN_PASSWORD_REQUIRE_UPPERCASE' => 'nullable|boolean',
            'NDIT_LOGIN_PASSWORD_REQUIRE_LOWERCASE' => 'nullable|boolean',
            'NDIT_LOGIN_PASSWORD_REQUIRE_NUMBERS' => 'nullable|boolean',
            'NDIT_LOGIN_PASSWORD_REQUIRE_SPECIAL_CHARS' => 'nullable|boolean',
            'NDIT_LOGIN_PASSWORD_CHECK_COMMON' => 'nullable|boolean',

            'NDIT_LOGIN_LAYOUT' => 'nullable|in:centered,split-left,split-right,fullscreen,card,youtube-video,tidal,animated-birds,particle-network,aurora-waves',
            'NDIT_LOGIN_VIDEO_URL' => 'nullable|string|max:500',
            'NDIT_LOGIN_VIDEO_BLUR' => 'nullable|string|max:20',
            'NDIT_LOGIN_VIDEO_OVERLAY_COLOR' => 'nullable|string|max:30',
            'NDIT_LOGIN_VIDEO_OVERLAY_OPACITY' => 'nullable|numeric|min:0|max:1',
            'NDIT_LOGIN_VIDEO_SOUND' => 'nullable|boolean',
            'NDIT_LOGIN_TIDAL_COLOR' => 'nullable|string|max:30',
            'NDIT_LOGIN_TIDAL_SPEED' => 'nullable|numeric|min:0',
            'NDIT_LOGIN_TIDAL_BUBBLES' => 'nullable|boolean',
            'NDIT_LOGIN_BIRDS_COLOR' => 'nullable|string|max:30',
            'NDIT_LOGIN_AURORA_COLOR' => 'nullable|string|max:30',
            'NDIT_LOGIN_AURORA_SPEED' => 'nullable|numeric|min:0',
            'NDIT_LOGIN_AURORA_INTENSITY' => 'nullable|numeric|min:0|max:1',
            'NDIT_LOGIN_PARTICLE_COLOR' => 'nullable|string|max:30',
            'NDIT_LOGIN_PARTICLE_DENSITY' => 'nullable|integer|min:0',
            'NDIT_LOGIN_PARTICLE_LINK_DISTANCE' => 'nullable|integer|min:0',
            'NDIT_LOGIN_PARTICLE_INTERACTIVE' => 'nullable|boolean',
            'NDIT_LOGIN_APP_NAME' => 'nullable|string|max:255',
            'NDIT_LOGIN_BACKGROUND_IMAGE' => 'nullable|string|max:500',
            'NDIT_LOGIN_LOGO' => 'nullable|string|max:500',
            'NDIT_LOGIN_LOGO_DARK' => 'nullable|string|max:500',
            'NDIT_LOGIN_LOGO_HEIGHT' => 'nullable|string|max:20',
            'NDIT_LOGIN_LOGO_BORDER_RADIUS' => 'nullable|string|max:20',
            'NDIT_LOGIN_REDIRECT_AFTER_LOGIN' => 'nullable|string|max:255|regex:/^(\/.*)?$/',
            'NDIT_LOGIN_REDIRECT_AFTER_LOGOUT' => 'nullable|string|max:255|regex:/^(\/.*)?$/',
            'NDIT_LOGIN_REDIRECT_AFTER_REGISTER' => 'nullable|string|max:255|regex:/^(\/.*)?$/',
            'NDIT_LOGIN_REDIRECT_AFTER_EMAIL_VERIFICATION' => 'nullable|string|max:255|regex:/^(\/.*)?$/',
            'NDIT_LOGIN_REGISTRATION_ENABLED' => 'nullable|boolean',
            'NDIT_LOGIN_REQUIRE_EMAIL_VERIFICATION' => 'nullable|boolean',
            'NDIT_LOGIN_REGISTRATION_AUTO_LOGIN' => 'nullable|boolean',
            'NDIT_LOGIN_DISABLE_PASSWORD' => 'nullable|boolean',
            'NDIT_LOGIN_REMEMBER_ME' => 'nullable|boolean',
            'NDIT_LOGIN_FORGOT_PASSWORD' => 'nullable|boolean',
            'NDIT_LOGIN_FIELD' => 'nullable|in:email,username,both',
            'NDIT_LOGIN_CAPTCHA_LOGIN' => 'nullable|boolean',
            'NDIT_LOGIN_CAPTCHA_REGISTER' => 'nullable|boolean',
            'NDIT_LOGIN_OTP_ENABLED' => 'nullable|boolean',
            'NDIT_LOGIN_OTP_LENGTH' => 'nullable|integer|min:4|max:8',
            'NDIT_LOGIN_OTP_EXPIRE' => 'nullable|integer|min:1|max:60',
            'NDIT_LOGIN_OTP_MAX_RESEND' => 'nullable|integer|min:1|max:20',
            'NDIT_LOGIN_OTP_RESEND_COOLDOWN' => 'nullable|integer|min:10|max:600',
            'NDIT_LOGIN_2FA_ENABLED' => 'nullable|boolean',
            'NDIT_LOGIN_2FA_ALLOW_SKIP' => 'nullable|boolean',
            'NDIT_LOGIN_2FA_IGNORE_COOKIE_DAYS' => 'nullable|integer|min:1|max:365',
            'NDIT_LOGIN_2FA_FORCED_ROLES' => 'nullable|string|max:255',
            'NDIT_LOGIN_ENABLE_MAGIC_LINKS' => 'nullable|boolean',
            'NDIT_LOGIN_EMAIL_MAGIC_LINK_SUBJECT' => 'nullable|string|max:255',
            'NDIT_LOGIN_MAGIC_LINK_EXPIRE' => 'nullable|integer|min:1|max:60',
            'NDIT_LOGIN_SOCIAL_ENABLED' => 'nullable|boolean',
            'NDIT_LOGIN_SOCIAL_AUTO_REGISTER' => 'nullable|boolean',
            'NDIT_LOGIN_SOCIAL_LINK_EXISTING' => 'nullable|boolean',
            'NDIT_LOGIN_SOCIAL_AUTO_VERIFY_EMAIL' => 'nullable|boolean',
            'NDIT_LOGIN_LOCKOUT_ENABLED' => 'nullable|boolean',
            'NDIT_LOGIN_LOCKOUT_MAX_ATTEMPTS' => 'nullable|integer|min:1|max:50',
            'NDIT_LOGIN_LOCKOUT_DURATION' => 'nullable|integer|min:1|max:1440',
            'NDIT_LOGIN_SHOW_ATTEMPTS_LEFT' => 'nullable|boolean',
            'NDIT_LOGIN_VERIFICATION_EXPIRE' => 'nullable|integer|min:1|max:1440',
            'NDIT_LOGIN_PASSWORD_RESET_EXPIRE' => 'nullable|integer|min:1|max:1440',
            'NDIT_LOGIN_EMAIL_OTP' => 'nullable|boolean',
            'NDIT_LOGIN_EMAIL_PASSWORD_RESET' => 'nullable|boolean',
            'NDIT_LOGIN_EMAIL_VERIFY' => 'nullable|boolean',
            'NDIT_LOGIN_EMAIL_WELCOME' => 'nullable|boolean',
            'NDIT_LOGIN_EMAIL_MAGIC_LINK' => 'nullable|boolean',

            'NDIT_LOGIN_CAPTCHA_LABEL' => 'nullable|string|max:255',
            'NDIT_LOGIN_CAPTCHA_PLACEHOLDER' => 'nullable|string|max:255',
            'NDIT_LOGIN_CAPTCHA_ERROR' => 'nullable|string|max:255',
            'NDIT_LOGIN_CAPTCHA_MIN' => 'nullable|integer|min:0|max:100',
            'NDIT_LOGIN_CAPTCHA_MAX' => 'nullable|integer|min:1|max:1000',

            'NDIT_LOGIN_OTP_TITLE' => 'nullable|string|max:255',
            'NDIT_LOGIN_OTP_SUBTITLE' => 'nullable|string|max:500',
            'NDIT_LOGIN_OTP_LABEL' => 'nullable|string|max:255',
            'NDIT_LOGIN_OTP_PLACEHOLDER' => 'nullable|string|max:255',
            'NDIT_LOGIN_OTP_SUBMIT_BUTTON' => 'nullable|string|max:100',
            'NDIT_LOGIN_OTP_RESEND_BUTTON' => 'nullable|string|max:100',
            'NDIT_LOGIN_OTP_ERROR' => 'nullable|string|max:500',
            'NDIT_LOGIN_OTP_RESEND_SUCCESS' => 'nullable|string|max:500',
            'NDIT_LOGIN_OTP_MAX_RESEND_ERROR' => 'nullable|string|max:500',
            'NDIT_LOGIN_OTP_BG_TITLE' => 'nullable|string|max:255',
            'NDIT_LOGIN_OTP_BG_DESCRIPTION' => 'nullable|string|max:500',

            'NDIT_LOGIN_2FA_SETUP_TITLE' => 'nullable|string|max:255',
            'NDIT_LOGIN_2FA_SETUP_SUBTITLE' => 'nullable|string|max:500',
            'NDIT_LOGIN_2FA_CHALLENGE_TITLE' => 'nullable|string|max:255',
            'NDIT_LOGIN_2FA_CHALLENGE_SUBTITLE' => 'nullable|string|max:500',

            'NDIT_LOGIN_SOCIAL_GOOGLE' => 'nullable|boolean',
            'NDIT_LOGIN_SOCIAL_FACEBOOK' => 'nullable|boolean',
            'NDIT_LOGIN_SOCIAL_GITHUB' => 'nullable|boolean',
            'NDIT_LOGIN_SOCIAL_TWITTER' => 'nullable|boolean',
            'NDIT_LOGIN_SOCIAL_LINKEDIN' => 'nullable|boolean',
            'NDIT_LOGIN_SOCIAL_BITBUCKET' => 'nullable|boolean',
            'NDIT_LOGIN_SOCIAL_GITLAB' => 'nullable|boolean',
            'NDIT_LOGIN_SOCIAL_SLACK' => 'nullable|boolean',
            'NDIT_LOGIN_SOCIAL_DIVIDER' => 'nullable|string|max:255',

            'NDIT_LOGIN_LOCKOUT_AUTO_REDIRECT' => 'nullable|boolean',
            'NDIT_LOGIN_LOCKOUT_MESSAGE' => 'nullable|string|max:500',
            'NDIT_LOGIN_LOCKOUT_TITLE' => 'nullable|string|max:255',
            'NDIT_LOGIN_LOCKOUT_SUBTITLE' => 'nullable|string|max:500',

            'NDIT_LOGIN_EMAIL_OTP_SUBJECT' => 'nullable|string|max:255',
            'NDIT_LOGIN_EMAIL_PASSWORD_RESET_SUBJECT' => 'nullable|string|max:255',
            'NDIT_LOGIN_EMAIL_VERIFY_SUBJECT' => 'nullable|string|max:255',
            'NDIT_LOGIN_EMAIL_WELCOME_SUBJECT' => 'nullable|string|max:255',

            'dashboard_colors' => 'nullable|array',
            'dashboard_colors.light' => 'nullable|array',
            'dashboard_colors.dark' => 'nullable|array',
            'dashboard_colors.light.*.hex' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'dashboard_colors.light.*.alpha' => 'nullable|integer|min:0|max:100',
            'dashboard_colors.dark.*.hex' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'dashboard_colors.dark.*.alpha' => 'nullable|integer|min:0|max:100',

            'NDIT_LOGIN_BG_TITLE' => 'nullable|string|max:255',
            'NDIT_LOGIN_BG_DESCRIPTION' => 'nullable|string|max:500',
            'NDIT_LOGIN_REGISTER_BG_TITLE' => 'nullable|string|max:255',
            'NDIT_LOGIN_REGISTER_BG_DESCRIPTION' => 'nullable|string|max:500',
            'NDIT_LOGIN_VERIFY_EMAIL_TITLE' => 'nullable|string|max:255',
            'NDIT_LOGIN_VERIFY_EMAIL_SUBTITLE' => 'nullable|string|max:500',
            'NDIT_LOGIN_VERIFY_EMAIL_BG_TITLE' => 'nullable|string|max:255',
            'NDIT_LOGIN_VERIFY_EMAIL_BG_DESCRIPTION' => 'nullable|string|max:500',
            'NDIT_LOGIN_EMAIL_NOT_VERIFIED_TITLE' => 'nullable|string|max:255',
            'NDIT_LOGIN_EMAIL_NOT_VERIFIED_SUBTITLE' => 'nullable|string|max:500',
            'NDIT_LOGIN_EMAIL_NOT_VERIFIED_BG_TITLE' => 'nullable|string|max:255',
            'NDIT_LOGIN_EMAIL_NOT_VERIFIED_BG_DESCRIPTION' => 'nullable|string|max:500',
            'NDIT_LOGIN_FORGOT_PASSWORD_TITLE' => 'nullable|string|max:255',
            'NDIT_LOGIN_FORGOT_PASSWORD_SUBTITLE' => 'nullable|string|max:500',
            'NDIT_LOGIN_FORGOT_PASSWORD_BG_TITLE' => 'nullable|string|max:255',
            'NDIT_LOGIN_FORGOT_PASSWORD_BG_DESCRIPTION' => 'nullable|string|max:500',
            'NDIT_LOGIN_RESET_PASSWORD_TITLE' => 'nullable|string|max:255',
            'NDIT_LOGIN_RESET_PASSWORD_SUBTITLE' => 'nullable|string|max:500',
            'NDIT_LOGIN_RESET_PASSWORD_BG_TITLE' => 'nullable|string|max:255',
            'NDIT_LOGIN_RESET_PASSWORD_BG_SUBTITLE' => 'nullable|string|max:500',
            'NDIT_LOGIN_RESET_PASSWORD_BG_DESCRIPTION' => 'nullable|string|max:500',

            'NDIT_DASHBOARD_FREEPIK_KEY' => 'nullable|string|max:255',
            'NDIT_DASHBOARD_PEXELS_KEY' => 'nullable|string|max:255',
            'NDIT_DASHBOARD_UNSPLASH_ACCESS_KEY' => 'nullable|string|max:255',
            'NDIT_DASHBOARD_PIXABAY_KEY' => 'nullable|string|max:255',
            'NDIT_DASHBOARD_MEDIA_MAX_SIZE' => 'nullable|integer|min:1|max:1048576',

            'NDIT_LOGIN_PASSKEYS_ENABLED' => 'nullable|boolean',
            'NDIT_LOGIN_PASSKEYS_DIVIDER' => 'nullable|string|max:255',
            'NDIT_LOGIN_PASSKEYS_LOGIN_BUTTON' => 'nullable|string|max:255',
            'NDIT_LOGIN_PASSKEYS_SETUP_TITLE' => 'nullable|string|max:255',
            'NDIT_LOGIN_PASSKEYS_SETUP_SUBTITLE' => 'nullable|string|max:500',
            'NDIT_LOGIN_PASSKEYS_SETUP_BUTTON' => 'nullable|string|max:100',
            'NDIT_LOGIN_PASSKEYS_ROUTE' => 'nullable|string|max:100',
            'NDIT_LOGIN_PASSKEYS_REMOVE_ROUTE' => 'nullable|string|max:100',
            'NDIT_LOGIN_PASSKEYS_REMOVE_TITLE' => 'nullable|string|max:255',
            'NDIT_LOGIN_PASSKEYS_REMOVE_SUBTITLE' => 'nullable|string|max:500',
            'NDIT_LOGIN_PASSKEYS_REMOVE_BUTTON' => 'nullable|string|max:100',
            'NDIT_LOGIN_PASSKEYS_EMPTY_TEXT' => 'nullable|string|max:500',
            'NDIT_LOGIN_PASSKEYS_CDN' => 'nullable|string|max:500',
        ]);

        $booleans = $this->booleanKeys();

        if (array_key_exists('dashboard_colors', $validated)) {
            $submitted = $validated['dashboard_colors'] ?? [];
            $cleaned = [];

            foreach (['light', 'dark'] as $mode) {
                if (! isset($submitted[$mode])) {
                    continue;
                }
                foreach ($submitted[$mode] as $var => $config) {
                    if (is_array($config) && isset($config['hex'], $config['alpha'])) {
                        $cleaned[$mode][$var] = [
                            'hex' => $config['hex'],
                            'alpha' => (int) $config['alpha'],
                        ];
                    }
                }
            }

            DashboardColors::save(empty($cleaned) ? ['light' => [], 'dark' => []] : $cleaned);
            unset($validated['dashboard_colors']);
        }

        $envPath = base_path('.env');

        if (! file_exists($envPath)) {
            return response()->json(['success' => false, 'message' => '.env file not found.'], 500);
        }

        $content = file_get_contents($envPath);
        $defaults = $this->defaultValues();

        foreach ($validated as $key => $value) {
            if ($value === null) {
                $content = $this->removeEnvLine($content, $key);
                continue;
            }

            if (array_key_exists($key, $defaults)) {
                if (in_array($key, $booleans, true)) {
                    $matchesDefault = (bool) $value === (bool) $defaults[$key];
                } else {
                    $matchesDefault = (string) $value === (string) $defaults[$key];
                }

                if ($matchesDefault) {
                    $content = $this->removeEnvLine($content, $key);
                    continue;
                }
            }

            $envValue = in_array($key, $booleans, true)
                ? ($value ? 'true' : 'false')
                : (string) $value;

            $sanitized = str_replace('"', "'", $envValue);
            $serialized = "\"{$sanitized}\"";

            if (preg_match("/^{$key}=/m", $content)) {
                $content = preg_replace("/^{$key}=.*/m", "{$key}={$serialized}", $content);
            } else {
                $content = rtrim($content)."\n{$key}={$serialized}\n";
            }
        }

        file_put_contents($envPath, $content);

        try {
            Artisan::call('config:clear');
        } catch (\Throwable $e) {
        }

        return response()->json(['success' => true, 'message' => 'System settings saved successfully.']);
    }

    public function clearConfigCache(): JsonResponse {
        try {
            Artisan::call('config:clear');

            return response()->json(['success' => true, 'message' => 'Config cache cleared.']);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Config clear skipped.'], 200);
        }
    }

    protected function booleanKeys(): array {
        return [
            'NDIT_DASHBOARD_SIDEBAR_ACCORDION_COMPACT',
            'NDIT_DASHBOARD_COLLAPSIBLE_SIDEBAR',
            'NDIT_DASHBOARD_DISABLE_EXAMPLES',
            'NDIT_DASHBOARD_ENABLE_INVITATION',
            'NDIT_DASHBOARD_ENABLE_AUDIT_LOGS',
            'NDIT_DASHBOARD_SHOW_ROLES_MENU',
            'NDIT_DASHBOARD_SHOW_PRIVILEGES_MENU',
            'NDIT_DASHBOARD_SHOW_RESOURCES_MENU',
            'NDIT_DASHBOARD_ENABLE_PROFILE_PHOTO',
            'NDIT_DASHBOARD_ENABLE_GRAVATAR',
            'NDIT_DASHBOARD_ADMIN_BAR_ENABLED',
            'NDIT_CACHE_ENABLED',
            'NDIT_AUDIT_ENABLED',
            'DELETE_PREVIOUS_ACCESS_TOKENS_ON_LOGIN',
            'NDIT_DISABLE_API',
            'NDIT_DISABLE_COMMANDS',
            'NDIT_LOGIN_PASSWORD_REQUIRE_UPPERCASE',
            'NDIT_LOGIN_PASSWORD_REQUIRE_LOWERCASE',
            'NDIT_LOGIN_PASSWORD_REQUIRE_NUMBERS',
            'NDIT_LOGIN_PASSWORD_REQUIRE_SPECIAL_CHARS',
            'NDIT_LOGIN_PASSWORD_CHECK_COMMON',
            'NDIT_LOGIN_REGISTRATION_ENABLED',
            'NDIT_LOGIN_REQUIRE_EMAIL_VERIFICATION',
            'NDIT_LOGIN_REMEMBER_ME',
            'NDIT_LOGIN_FORGOT_PASSWORD',
            'NDIT_LOGIN_CAPTCHA_LOGIN',
            'NDIT_LOGIN_CAPTCHA_REGISTER',
            'NDIT_LOGIN_OTP_ENABLED',
            'NDIT_LOGIN_2FA_ENABLED',
            'NDIT_LOGIN_2FA_ALLOW_SKIP',
            'NDIT_LOGIN_ENABLE_MAGIC_LINKS',
            'NDIT_LOGIN_SOCIAL_ENABLED',
            'NDIT_LOGIN_SOCIAL_AUTO_REGISTER',
            'NDIT_LOGIN_LOCKOUT_ENABLED',
            'NDIT_LOGIN_EMAIL_OTP',
            'NDIT_LOGIN_EMAIL_PASSWORD_RESET',
            'NDIT_LOGIN_EMAIL_VERIFY',
            'NDIT_LOGIN_EMAIL_WELCOME',
            'NDIT_LOGIN_EMAIL_MAGIC_LINK',
            'NDIT_LOGIN_PASSWORD_REQUIRE_CONFIRMATION',
            'NDIT_LOGIN_PASSWORD_DISALLOW_USER_INFO',
            'NDIT_LOGIN_REGISTRATION_AUTO_LOGIN',
            'NDIT_LOGIN_DISABLE_PASSWORD',
            'NDIT_LOGIN_SOCIAL_LINK_EXISTING',
            'NDIT_LOGIN_SOCIAL_AUTO_VERIFY_EMAIL',
            'NDIT_LOGIN_SOCIAL_GOOGLE',
            'NDIT_LOGIN_SOCIAL_FACEBOOK',
            'NDIT_LOGIN_SOCIAL_GITHUB',
            'NDIT_LOGIN_SOCIAL_TWITTER',
            'NDIT_LOGIN_SOCIAL_LINKEDIN',
            'NDIT_LOGIN_SOCIAL_BITBUCKET',
            'NDIT_LOGIN_SOCIAL_GITLAB',
            'NDIT_LOGIN_SOCIAL_SLACK',
            'NDIT_LOGIN_LOCKOUT_AUTO_REDIRECT',
            'NDIT_LOGIN_SHOW_ATTEMPTS_LEFT',
            'NDIT_LOGIN_VIDEO_SOUND',
            'NDIT_LOGIN_TIDAL_BUBBLES',
            'NDIT_LOGIN_PARTICLE_INTERACTIVE',
            'NDIT_LOGIN_PASSKEYS_ENABLED',
        ];
    }

    protected function gatherSettings(): array {
        return [
            'NDIT_DASHBOARD_APP_NAME' => config('ndit-dashboard.branding.app_name'),
            'NDIT_DASHBOARD_LOGO_HEIGHT' => config('ndit-dashboard.branding.logo_height'),
            'NDIT_DASHBOARD_SIDEBAR_BG' => config('ndit-dashboard.branding.sidebar_bg'),
            'NDIT_DASHBOARD_SIDEBAR_TEXT' => config('ndit-dashboard.branding.sidebar_text'),
            'NDIT_DASHBOARD_SIDEBAR_PRIMARY' => config('ndit-dashboard.branding.sidebar_primary'),
            'NDIT_DASHBOARD_SIDEBAR_ACCENT' => config('ndit-dashboard.branding.sidebar_accent'),
            'NDIT_DASHBOARD_SIDEBAR_ACCENT_FOREGROUND' => config('ndit-dashboard.branding.sidebar_accent_foreground'),
            'NDIT_DASHBOARD_SIDEBAR_HEADER_BORDER' => config('ndit-dashboard.branding.sidebar_header_border'),
            'NDIT_DASHBOARD_SIDEBAR_ACCORDION_COMPACT' => config('ndit-dashboard.branding.sidebar_accordion_compact'),
            'NDIT_DASHBOARD_SIDEBAR_ACCORDION_OPEN_SECTIONS' => config('ndit-dashboard.branding.sidebar_accordion_open_sections'),
            'NDIT_DASHBOARD_SIDEBAR_LOGO' => config('ndit-dashboard.branding.sidebar_logo'),
            'NDIT_DASHBOARD_COLLAPSIBLE_SIDEBAR' => config('ndit-dashboard.collapsible_sidebar'),
            'NDIT_DASHBOARD_DISABLE_EXAMPLES' => config('ndit-dashboard.disable_examples'),
            'NDIT_DASHBOARD_ENABLE_INVITATION' => config('ndit-dashboard.features.invitation_system'),
            'NDIT_DASHBOARD_ENABLE_AUDIT_LOGS' => config('ndit-dashboard.features.audit_logs'),
            'NDIT_DASHBOARD_SHOW_ROLES_MENU' => config('ndit-dashboard.features.show_roles_menu'),
            'NDIT_DASHBOARD_SHOW_PRIVILEGES_MENU' => config('ndit-dashboard.features.show_privileges_menu'),
            'NDIT_DASHBOARD_SHOW_RESOURCES_MENU' => config('ndit-dashboard.features.show_resources_menu'),
            'NDIT_DASHBOARD_ENABLE_PROFILE_PHOTO' => config('ndit-dashboard.features.profile_photo_upload'),
            'NDIT_DASHBOARD_ENABLE_GRAVATAR' => config('ndit-dashboard.features.gravatar'),
            'NDIT_DASHBOARD_NOTIFICATION_STYLE' => config('ndit-dashboard.notifications.notification_style'),
            'NDIT_DASHBOARD_TOAST_POSITION' => config('ndit-dashboard.notifications.toast_position'),
            'NDIT_DASHBOARD_ADMIN_BAR_ENABLED' => config('ndit-dashboard.admin_bar.enabled'),
            'NDIT_DASHBOARD_ADMIN_BAR_MESSAGE' => config('ndit-dashboard.admin_bar.message'),
            'NDIT_DASHBOARD_ADMIN_BAR_BG_COLOR' => config('ndit-dashboard.admin_bar.bg_color'),
            'NDIT_DASHBOARD_ADMIN_BAR_TEXT_COLOR' => config('ndit-dashboard.admin_bar.text_color'),
            'NDIT_DASHBOARD_ADMIN_BAR_ALIGN' => config('ndit-dashboard.admin_bar.align'),
            'NDIT_DASHBOARD_ADMIN_BAR_HEIGHT' => config('ndit-dashboard.admin_bar.height'),

            'NDIT_CACHE_ENABLED' => config('ndit.cache.enabled'),
            'NDIT_CACHE_TTL' => config('ndit.cache.ttl'),
            'NDIT_CACHE_STORE' => config('ndit.cache.store'),
            'DEFAULT_ROLE_SLUG' => config('ndit.default_user_role_slug'),
            'DELETE_PREVIOUS_ACCESS_TOKENS_ON_LOGIN' => config('ndit.delete_previous_access_tokens_on_login'),
            'NDIT_DISABLE_API' => config('ndit.disable_api'),
            'NDIT_DISABLE_COMMANDS' => config('ndit.disable_commands'),
            'NDIT_ROUTE_PREFIX' => config('ndit.route_prefix'),
            'NDIT_AUDIT_ENABLED' => config('ndit.audit.enabled'),
            'NDIT_AUDIT_RETENTION_DAYS' => config('ndit.audit.retention_days'),
            'NDIT_LOGIN_PASSWORD_MIN_LENGTH' => config('ndit-login.password.min_length'),
            'NDIT_LOGIN_PASSWORD_MAX_LENGTH' => config('ndit-login.password.max_length'),
            'NDIT_LOGIN_PASSWORD_REQUIRE_CONFIRMATION' => config('ndit-login.password.require_confirmation'),
            'NDIT_LOGIN_PASSWORD_DISALLOW_USER_INFO' => config('ndit-login.password.disallow_user_info'),
            'NDIT_LOGIN_PASSWORD_REQUIRE_UPPERCASE' => config('ndit-login.password.complexity.require_uppercase'),
            'NDIT_LOGIN_PASSWORD_REQUIRE_LOWERCASE' => config('ndit-login.password.complexity.require_lowercase'),
            'NDIT_LOGIN_PASSWORD_REQUIRE_NUMBERS' => config('ndit-login.password.complexity.require_numbers'),
            'NDIT_LOGIN_PASSWORD_REQUIRE_SPECIAL_CHARS' => config('ndit-login.password.complexity.require_special_chars'),
            'NDIT_LOGIN_PASSWORD_CHECK_COMMON' => config('ndit-login.password.check_common_passwords'),

            'NDIT_LOGIN_LAYOUT' => config('ndit-login.layout'),
            'NDIT_LOGIN_VIDEO_URL' => env('NDIT_LOGIN_VIDEO_URL', 'https://www.youtube.com/watch?v=JFMY5NxXDhw&t=10'),
            'NDIT_LOGIN_VIDEO_BLUR' => env('NDIT_LOGIN_VIDEO_BLUR', '4px'),
            'NDIT_LOGIN_VIDEO_OVERLAY_COLOR' => env('NDIT_LOGIN_VIDEO_OVERLAY_COLOR', '#111827'),
            'NDIT_LOGIN_VIDEO_OVERLAY_OPACITY' => env('NDIT_LOGIN_VIDEO_OVERLAY_OPACITY', 0.1),
            'NDIT_LOGIN_VIDEO_SOUND' => env('NDIT_LOGIN_VIDEO_SOUND', false),
            'NDIT_LOGIN_TIDAL_COLOR' => env('NDIT_LOGIN_TIDAL_COLOR', '#1f7a8c'),
            'NDIT_LOGIN_TIDAL_SPEED' => env('NDIT_LOGIN_TIDAL_SPEED', 1),
            'NDIT_LOGIN_TIDAL_BUBBLES' => env('NDIT_LOGIN_TIDAL_BUBBLES', true),
            'NDIT_LOGIN_BIRDS_COLOR' => env('NDIT_LOGIN_BIRDS_COLOR', '#f7f2ec'),
            'NDIT_LOGIN_AURORA_COLOR' => env('NDIT_LOGIN_AURORA_COLOR', '#0b1020'),
            'NDIT_LOGIN_AURORA_SPEED' => env('NDIT_LOGIN_AURORA_SPEED', 1),
            'NDIT_LOGIN_AURORA_INTENSITY' => env('NDIT_LOGIN_AURORA_INTENSITY', 0.5),
            'NDIT_LOGIN_PARTICLE_COLOR' => env('NDIT_LOGIN_PARTICLE_COLOR', '#0f172a'),
            'NDIT_LOGIN_PARTICLE_DENSITY' => env('NDIT_LOGIN_PARTICLE_DENSITY', 80),
            'NDIT_LOGIN_PARTICLE_LINK_DISTANCE' => env('NDIT_LOGIN_PARTICLE_LINK_DISTANCE', 130),
            'NDIT_LOGIN_PARTICLE_INTERACTIVE' => env('NDIT_LOGIN_PARTICLE_INTERACTIVE', true),
            'NDIT_LOGIN_APP_NAME' => config('ndit-login.branding.app_name'),
            'NDIT_LOGIN_BACKGROUND_IMAGE' => config('ndit-login.background_image'),
            'NDIT_LOGIN_LOGO' => config('ndit-login.branding.logo'),
            'NDIT_LOGIN_LOGO_DARK' => config('ndit-login.branding.logo_dark'),
            'NDIT_LOGIN_LOGO_HEIGHT' => config('ndit-login.branding.logo_height'),
            'NDIT_LOGIN_LOGO_BORDER_RADIUS' => config('ndit-login.branding.logo_border_radius'),
            'NDIT_LOGIN_REDIRECT_AFTER_LOGIN' => config('ndit-login.redirects.after_login'),
            'NDIT_LOGIN_REDIRECT_AFTER_LOGOUT' => config('ndit-login.redirects.after_logout'),
            'NDIT_LOGIN_REDIRECT_AFTER_REGISTER' => config('ndit-login.redirects.after_register'),
            'NDIT_LOGIN_REDIRECT_AFTER_EMAIL_VERIFICATION' => config('ndit-login.redirects.after_email_verification'),
            'NDIT_LOGIN_REGISTRATION_ENABLED' => config('ndit-login.registration.enabled'),
            'NDIT_LOGIN_REQUIRE_EMAIL_VERIFICATION' => config('ndit-login.registration.require_email_verification'),
            'NDIT_LOGIN_REGISTRATION_AUTO_LOGIN' => config('ndit-login.registration.auto_login'),
            'NDIT_LOGIN_DISABLE_PASSWORD' => config('ndit-login.features.disable_password'),
            'NDIT_LOGIN_REMEMBER_ME' => config('ndit-login.features.remember_me'),
            'NDIT_LOGIN_FORGOT_PASSWORD' => config('ndit-login.features.forgot_password'),
            'NDIT_LOGIN_FIELD' => config('ndit-login.login_field'),
            'NDIT_LOGIN_CAPTCHA_LOGIN' => config('ndit-login.captcha.enabled_login'),
            'NDIT_LOGIN_CAPTCHA_REGISTER' => config('ndit-login.captcha.enabled_register'),
            'NDIT_LOGIN_OTP_ENABLED' => config('ndit-login.otp.enabled'),
            'NDIT_LOGIN_OTP_LENGTH' => config('ndit-login.otp.length'),
            'NDIT_LOGIN_OTP_EXPIRE' => config('ndit-login.otp.expire'),
            'NDIT_LOGIN_OTP_MAX_RESEND' => config('ndit-login.otp.max_resend'),
            'NDIT_LOGIN_OTP_RESEND_COOLDOWN' => config('ndit-login.otp.resend_cooldown'),
            'NDIT_LOGIN_OTP_TITLE' => config('ndit-login.otp.title'),
            'NDIT_LOGIN_OTP_SUBTITLE' => config('ndit-login.otp.subtitle'),
            'NDIT_LOGIN_OTP_LABEL' => config('ndit-login.otp.label'),
            'NDIT_LOGIN_OTP_PLACEHOLDER' => config('ndit-login.otp.placeholder'),
            'NDIT_LOGIN_OTP_SUBMIT_BUTTON' => config('ndit-login.otp.submit_button'),
            'NDIT_LOGIN_OTP_RESEND_BUTTON' => config('ndit-login.otp.resend_button'),
            'NDIT_LOGIN_OTP_ERROR' => config('ndit-login.otp.error_message'),
            'NDIT_LOGIN_OTP_RESEND_SUCCESS' => config('ndit-login.otp.resend_success'),
            'NDIT_LOGIN_OTP_MAX_RESEND_ERROR' => config('ndit-login.otp.max_resend_error'),
            'NDIT_LOGIN_OTP_BG_TITLE' => config('ndit-login.otp.background_title'),
            'NDIT_LOGIN_OTP_BG_DESCRIPTION' => config('ndit-login.otp.background_description'),
            'NDIT_LOGIN_2FA_ENABLED' => config('ndit-login.two_factor.enabled'),
            'NDIT_LOGIN_2FA_ALLOW_SKIP' => config('ndit-login.two_factor.allow_skip'),
            'NDIT_LOGIN_2FA_IGNORE_COOKIE_DAYS' => config('ndit-login.two_factor.ignore_cookie_days'),
            'NDIT_LOGIN_2FA_FORCED_ROLES' => config('ndit-login.two_factor.forced_roles'),
            'NDIT_LOGIN_2FA_SETUP_TITLE' => config('ndit-login.two_factor.setup_title'),
            'NDIT_LOGIN_2FA_SETUP_SUBTITLE' => config('ndit-login.two_factor.setup_subtitle'),
            'NDIT_LOGIN_2FA_CHALLENGE_TITLE' => config('ndit-login.two_factor.challenge_title'),
            'NDIT_LOGIN_2FA_CHALLENGE_SUBTITLE' => config('ndit-login.two_factor.challenge_subtitle'),
            'NDIT_LOGIN_ENABLE_MAGIC_LINKS' => config('ndit-login.features.magic_links_enabled'),
            'NDIT_LOGIN_EMAIL_MAGIC_LINK_SUBJECT' => config('ndit-login.emails.magic_link.subject'),
            'NDIT_LOGIN_MAGIC_LINK_EXPIRE' => config('ndit-login.emails.magic_link.expire'),
            'NDIT_LOGIN_SOCIAL_ENABLED' => config('ndit-login.social.enabled'),
            'NDIT_LOGIN_SOCIAL_AUTO_REGISTER' => config('ndit-login.social.auto_register'),
            'NDIT_LOGIN_SOCIAL_LINK_EXISTING' => config('ndit-login.social.link_existing_accounts'),
            'NDIT_LOGIN_SOCIAL_AUTO_VERIFY_EMAIL' => config('ndit-login.social.auto_verify_email'),
            'NDIT_LOGIN_SOCIAL_GOOGLE' => config('ndit-login.social.providers.google.enabled'),
            'NDIT_LOGIN_SOCIAL_FACEBOOK' => config('ndit-login.social.providers.facebook.enabled'),
            'NDIT_LOGIN_SOCIAL_GITHUB' => config('ndit-login.social.providers.github.enabled'),
            'NDIT_LOGIN_SOCIAL_TWITTER' => config('ndit-login.social.providers.twitter.enabled'),
            'NDIT_LOGIN_SOCIAL_LINKEDIN' => config('ndit-login.social.providers.linkedin.enabled'),
            'NDIT_LOGIN_SOCIAL_BITBUCKET' => config('ndit-login.social.providers.bitbucket.enabled'),
            'NDIT_LOGIN_SOCIAL_GITLAB' => config('ndit-login.social.providers.gitlab.enabled'),
            'NDIT_LOGIN_SOCIAL_SLACK' => config('ndit-login.social.providers.slack.enabled'),
            'NDIT_LOGIN_SOCIAL_DIVIDER' => config('ndit-login.social.divider_text'),
            'NDIT_LOGIN_LOCKOUT_ENABLED' => config('ndit-login.lockout.enabled'),
            'NDIT_LOGIN_LOCKOUT_MAX_ATTEMPTS' => config('ndit-login.lockout.max_attempts'),
            'NDIT_LOGIN_LOCKOUT_DURATION' => config('ndit-login.lockout.duration_minutes'),
            'NDIT_LOGIN_SHOW_ATTEMPTS_LEFT' => config('ndit-login.lockout.show_attempts_left'),
            'NDIT_LOGIN_LOCKOUT_AUTO_REDIRECT' => config('ndit-login.lockout.auto_redirect'),
            'NDIT_LOGIN_LOCKOUT_MESSAGE' => config('ndit-login.lockout.message'),
            'NDIT_LOGIN_LOCKOUT_TITLE' => config('ndit-login.lockout.title'),
            'NDIT_LOGIN_LOCKOUT_SUBTITLE' => config('ndit-login.lockout.subtitle'),
            'NDIT_LOGIN_VERIFICATION_EXPIRE' => config('ndit-login.verification.expire'),
            'NDIT_LOGIN_PASSWORD_RESET_EXPIRE' => config('ndit-login.password_reset.expire'),
            'NDIT_LOGIN_EMAIL_OTP' => config('ndit-login.emails.otp.enabled'),
            'NDIT_LOGIN_EMAIL_PASSWORD_RESET' => config('ndit-login.emails.password_reset.enabled'),
            'NDIT_LOGIN_EMAIL_VERIFY' => config('ndit-login.emails.verify_email.enabled'),
            'NDIT_LOGIN_EMAIL_WELCOME' => config('ndit-login.emails.welcome.enabled'),
            'NDIT_LOGIN_EMAIL_MAGIC_LINK' => config('ndit-login.emails.magic_link.enabled'),
            'NDIT_LOGIN_EMAIL_OTP_SUBJECT' => config('ndit-login.emails.otp.subject'),
            'NDIT_LOGIN_EMAIL_PASSWORD_RESET_SUBJECT' => config('ndit-login.emails.password_reset.subject'),
            'NDIT_LOGIN_EMAIL_VERIFY_SUBJECT' => config('ndit-login.emails.verify_email.subject'),
            'NDIT_LOGIN_EMAIL_WELCOME_SUBJECT' => config('ndit-login.emails.welcome.subject'),

            'NDIT_LOGIN_CAPTCHA_LABEL' => config('ndit-login.captcha.label'),
            'NDIT_LOGIN_CAPTCHA_PLACEHOLDER' => config('ndit-login.captcha.placeholder'),
            'NDIT_LOGIN_CAPTCHA_ERROR' => config('ndit-login.captcha.error_message'),
            'NDIT_LOGIN_CAPTCHA_MIN' => config('ndit-login.captcha.min_number'),
            'NDIT_LOGIN_CAPTCHA_MAX' => config('ndit-login.captcha.max_number'),

            'NDIT_LOGIN_BG_TITLE' => config('ndit-login.pages.login.background_title'),
            'NDIT_LOGIN_BG_DESCRIPTION' => config('ndit-login.pages.login.background_description'),
            'NDIT_LOGIN_REGISTER_BG_TITLE' => config('ndit-login.pages.register.background_title'),
            'NDIT_LOGIN_REGISTER_BG_DESCRIPTION' => config('ndit-login.pages.register.background_description'),
            'NDIT_LOGIN_VERIFY_EMAIL_TITLE' => config('ndit-login.pages.verify_email.title'),
            'NDIT_LOGIN_VERIFY_EMAIL_SUBTITLE' => config('ndit-login.pages.verify_email.subtitle'),
            'NDIT_LOGIN_VERIFY_EMAIL_BG_TITLE' => config('ndit-login.pages.verify_email.background_title'),
            'NDIT_LOGIN_VERIFY_EMAIL_BG_DESCRIPTION' => config('ndit-login.pages.verify_email.background_description'),
            'NDIT_LOGIN_EMAIL_NOT_VERIFIED_TITLE' => config('ndit-login.pages.email_not_verified.title'),
            'NDIT_LOGIN_EMAIL_NOT_VERIFIED_SUBTITLE' => config('ndit-login.pages.email_not_verified.subtitle'),
            'NDIT_LOGIN_EMAIL_NOT_VERIFIED_BG_TITLE' => config('ndit-login.pages.email_not_verified.background_title'),
            'NDIT_LOGIN_EMAIL_NOT_VERIFIED_BG_DESCRIPTION' => config('ndit-login.pages.email_not_verified.background_description'),
            'NDIT_LOGIN_FORGOT_PASSWORD_TITLE' => config('ndit-login.pages.forgot_password.title'),
            'NDIT_LOGIN_FORGOT_PASSWORD_SUBTITLE' => config('ndit-login.pages.forgot_password.subtitle'),
            'NDIT_LOGIN_FORGOT_PASSWORD_BG_TITLE' => config('ndit-login.pages.forgot_password.background_title'),
            'NDIT_LOGIN_FORGOT_PASSWORD_BG_DESCRIPTION' => config('ndit-login.pages.forgot_password.background_description'),
            'NDIT_LOGIN_RESET_PASSWORD_TITLE' => config('ndit-login.pages.reset_password.title'),
            'NDIT_LOGIN_RESET_PASSWORD_SUBTITLE' => config('ndit-login.pages.reset_password.subtitle'),
            'NDIT_LOGIN_RESET_PASSWORD_BG_TITLE' => config('ndit-login.pages.reset_password.background_title'),
            'NDIT_LOGIN_RESET_PASSWORD_BG_SUBTITLE' => config('ndit-login.pages.reset_password.background_description'),
            'NDIT_LOGIN_RESET_PASSWORD_BG_DESCRIPTION' => config('ndit-login.pages.reset_password.background_description'),

            'NDIT_DASHBOARD_FREEPIK_KEY' => config('ndit-dashboard.media.api_keys.freepik'),
            'NDIT_DASHBOARD_PEXELS_KEY' => config('ndit-dashboard.media.api_keys.pexels'),
            'NDIT_DASHBOARD_UNSPLASH_ACCESS_KEY' => config('ndit-dashboard.media.api_keys.unsplash'),
            'NDIT_DASHBOARD_PIXABAY_KEY' => config('ndit-dashboard.media.api_keys.pixabay'),
            'NDIT_DASHBOARD_MEDIA_MAX_SIZE' => config('ndit-dashboard.media.max_size'),

            'NDIT_LOGIN_PASSKEYS_ENABLED' => config('ndit-login.passkeys.enabled', false),
            'NDIT_LOGIN_PASSKEYS_DIVIDER' => config('ndit-login.passkeys.divider_text'),
            'NDIT_LOGIN_PASSKEYS_LOGIN_BUTTON' => config('ndit-login.passkeys.login_button_text'),
            'NDIT_LOGIN_PASSKEYS_SETUP_TITLE' => config('ndit-login.passkeys.setup_title'),
            'NDIT_LOGIN_PASSKEYS_SETUP_SUBTITLE' => config('ndit-login.passkeys.setup_subtitle'),
            'NDIT_LOGIN_PASSKEYS_SETUP_BUTTON' => config('ndit-login.passkeys.setup_button_text'),
            'NDIT_LOGIN_PASSKEYS_ROUTE' => config('ndit-login.passkeys.route'),
            'NDIT_LOGIN_PASSKEYS_REMOVE_ROUTE' => config('ndit-login.passkeys.remove_route'),
            'NDIT_LOGIN_PASSKEYS_REMOVE_TITLE' => config('ndit-login.passkeys.remove_title'),
            'NDIT_LOGIN_PASSKEYS_REMOVE_SUBTITLE' => config('ndit-login.passkeys.remove_subtitle'),
            'NDIT_LOGIN_PASSKEYS_REMOVE_BUTTON' => config('ndit-login.passkeys.remove_button_text'),
            'NDIT_LOGIN_PASSKEYS_EMPTY_TEXT' => config('ndit-login.passkeys.empty_text'),
            'NDIT_LOGIN_PASSKEYS_CDN' => config('ndit-login.passkeys.cdn_url'),
        ];
    }

    protected function removeEnvLine(string $content, string $key): string
    {
        if (preg_match("/^{$key}=/m", $content)) {
            $content = preg_replace("/^{$key}=.*\n?/m", '', $content);

            return rtrim($content)."\n";
        }

        return $content;
    }

    protected function defaultValues(): array
    {
        return [
            'NDIT_DASHBOARD_APP_NAME' => null,
            'NDIT_DASHBOARD_LOGO_HEIGHT' => '32px',
            'NDIT_DASHBOARD_SIDEBAR_BG' => null,
            'NDIT_DASHBOARD_SIDEBAR_TEXT' => null,
            'NDIT_DASHBOARD_SIDEBAR_PRIMARY' => null,
            'NDIT_DASHBOARD_SIDEBAR_ACCENT' => null,
            'NDIT_DASHBOARD_SIDEBAR_ACCENT_FOREGROUND' => null,
            'NDIT_DASHBOARD_SIDEBAR_HEADER_BORDER' => null,
            'NDIT_DASHBOARD_SIDEBAR_ACCORDION_COMPACT' => false,
            'NDIT_DASHBOARD_SIDEBAR_ACCORDION_OPEN_SECTIONS' => 1,
            'NDIT_DASHBOARD_SIDEBAR_LOGO' => null,
            'NDIT_DASHBOARD_COLLAPSIBLE_SIDEBAR' => true,
            'NDIT_DASHBOARD_DISABLE_EXAMPLES' => false,
            'NDIT_DASHBOARD_ENABLE_INVITATION' => true,
            'NDIT_DASHBOARD_ENABLE_AUDIT_LOGS' => true,
            'NDIT_DASHBOARD_SHOW_ROLES_MENU' => true,
            'NDIT_DASHBOARD_SHOW_PRIVILEGES_MENU' => true,
            'NDIT_DASHBOARD_SHOW_RESOURCES_MENU' => true,
            'NDIT_DASHBOARD_ENABLE_PROFILE_PHOTO' => false,
            'NDIT_DASHBOARD_ENABLE_GRAVATAR' => false,
            'NDIT_DASHBOARD_NOTIFICATION_STYLE' => 'legacy',
            'NDIT_DASHBOARD_TOAST_POSITION' => 'bottom-right',
            'NDIT_DASHBOARD_ADMIN_BAR_ENABLED' => false,
            'NDIT_DASHBOARD_ADMIN_BAR_MESSAGE' => '',
            'NDIT_DASHBOARD_ADMIN_BAR_BG_COLOR' => '#000000',
            'NDIT_DASHBOARD_ADMIN_BAR_TEXT_COLOR' => '#ffffff',
            'NDIT_DASHBOARD_ADMIN_BAR_ALIGN' => 'left',
            'NDIT_DASHBOARD_ADMIN_BAR_HEIGHT' => '40px',

            'NDIT_CACHE_ENABLED' => true,
            'NDIT_CACHE_TTL' => 300,
            'NDIT_CACHE_STORE' => null,
            'DEFAULT_ROLE_SLUG' => 'user',
            'DELETE_PREVIOUS_ACCESS_TOKENS_ON_LOGIN' => false,
            'NDIT_DISABLE_API' => false,
            'NDIT_DISABLE_COMMANDS' => false,
            'NDIT_ROUTE_PREFIX' => 'api',
            'NDIT_AUDIT_ENABLED' => true,
            'NDIT_AUDIT_RETENTION_DAYS' => 30,

            'NDIT_LOGIN_PASSWORD_MIN_LENGTH' => 8,
            'NDIT_LOGIN_PASSWORD_MAX_LENGTH' => null,
            'NDIT_LOGIN_PASSWORD_REQUIRE_CONFIRMATION' => true,
            'NDIT_LOGIN_PASSWORD_DISALLOW_USER_INFO' => false,
            'NDIT_LOGIN_PASSWORD_REQUIRE_UPPERCASE' => false,
            'NDIT_LOGIN_PASSWORD_REQUIRE_LOWERCASE' => false,
            'NDIT_LOGIN_PASSWORD_REQUIRE_NUMBERS' => false,
            'NDIT_LOGIN_PASSWORD_REQUIRE_SPECIAL_CHARS' => false,
            'NDIT_LOGIN_PASSWORD_CHECK_COMMON' => false,

            'NDIT_LOGIN_LAYOUT' => 'centered',
            'NDIT_LOGIN_VIDEO_URL' => 'https://www.youtube.com/watch?v=JFMY5NxXDhw&t=10',
            'NDIT_LOGIN_VIDEO_BLUR' => '4px',
            'NDIT_LOGIN_VIDEO_OVERLAY_COLOR' => '#111827',
            'NDIT_LOGIN_VIDEO_OVERLAY_OPACITY' => 0.1,
            'NDIT_LOGIN_VIDEO_SOUND' => false,
            'NDIT_LOGIN_TIDAL_COLOR' => '#1f7a8c',
            'NDIT_LOGIN_TIDAL_SPEED' => 1,
            'NDIT_LOGIN_TIDAL_BUBBLES' => true,
            'NDIT_LOGIN_BIRDS_COLOR' => '#f7f2ec',
            'NDIT_LOGIN_AURORA_COLOR' => '#0b1020',
            'NDIT_LOGIN_AURORA_SPEED' => 1,
            'NDIT_LOGIN_AURORA_INTENSITY' => 0.5,
            'NDIT_LOGIN_PARTICLE_COLOR' => '#0f172a',
            'NDIT_LOGIN_PARTICLE_DENSITY' => 80,
            'NDIT_LOGIN_PARTICLE_LINK_DISTANCE' => 130,
            'NDIT_LOGIN_PARTICLE_INTERACTIVE' => true,
            'NDIT_LOGIN_APP_NAME' => null,
            'NDIT_LOGIN_BACKGROUND_IMAGE' => 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=1920&q=80',
            'NDIT_LOGIN_LOGO' => null,
            'NDIT_LOGIN_LOGO_DARK' => null,
            'NDIT_LOGIN_LOGO_HEIGHT' => '48px',
            'NDIT_LOGIN_LOGO_BORDER_RADIUS' => '0',
            'NDIT_LOGIN_REDIRECT_AFTER_LOGIN' => '/',
            'NDIT_LOGIN_REDIRECT_AFTER_LOGOUT' => '/login',
            'NDIT_LOGIN_REDIRECT_AFTER_REGISTER' => '/',
            'NDIT_LOGIN_REDIRECT_AFTER_EMAIL_VERIFICATION' => '/login',
            'NDIT_LOGIN_REGISTRATION_ENABLED' => true,
            'NDIT_LOGIN_REQUIRE_EMAIL_VERIFICATION' => false,
            'NDIT_LOGIN_REGISTRATION_AUTO_LOGIN' => true,
            'NDIT_LOGIN_DISABLE_PASSWORD' => false,
            'NDIT_LOGIN_REMEMBER_ME' => true,
            'NDIT_LOGIN_FORGOT_PASSWORD' => true,
            'NDIT_LOGIN_FIELD' => 'email',
            'NDIT_LOGIN_CAPTCHA_LOGIN' => false,
            'NDIT_LOGIN_CAPTCHA_REGISTER' => false,
            'NDIT_LOGIN_OTP_ENABLED' => false,
            'NDIT_LOGIN_OTP_LENGTH' => 4,
            'NDIT_LOGIN_OTP_EXPIRE' => 5,
            'NDIT_LOGIN_OTP_MAX_RESEND' => 3,
            'NDIT_LOGIN_OTP_RESEND_COOLDOWN' => 60,
            'NDIT_LOGIN_2FA_ENABLED' => false,
            'NDIT_LOGIN_2FA_ALLOW_SKIP' => false,
            'NDIT_LOGIN_2FA_IGNORE_COOKIE_DAYS' => 30,
            'NDIT_LOGIN_2FA_FORCED_ROLES' => '',
            'NDIT_LOGIN_ENABLE_MAGIC_LINKS' => false,
            'NDIT_LOGIN_EMAIL_MAGIC_LINK_SUBJECT' => 'Your Magic Login Link',
            'NDIT_LOGIN_MAGIC_LINK_EXPIRE' => 5,
            'NDIT_LOGIN_SOCIAL_ENABLED' => false,
            'NDIT_LOGIN_SOCIAL_AUTO_REGISTER' => true,
            'NDIT_LOGIN_SOCIAL_LINK_EXISTING' => true,
            'NDIT_LOGIN_SOCIAL_AUTO_VERIFY_EMAIL' => true,
            'NDIT_LOGIN_LOCKOUT_ENABLED' => true,
            'NDIT_LOGIN_LOCKOUT_MAX_ATTEMPTS' => 5,
            'NDIT_LOGIN_LOCKOUT_DURATION' => 15,
            'NDIT_LOGIN_SHOW_ATTEMPTS_LEFT' => false,
            'NDIT_LOGIN_VERIFICATION_EXPIRE' => 60,
            'NDIT_LOGIN_PASSWORD_RESET_EXPIRE' => 60,
            'NDIT_LOGIN_EMAIL_OTP' => true,
            'NDIT_LOGIN_EMAIL_PASSWORD_RESET' => true,
            'NDIT_LOGIN_EMAIL_VERIFY' => true,
            'NDIT_LOGIN_EMAIL_WELCOME' => true,
            'NDIT_LOGIN_EMAIL_MAGIC_LINK' => true,

            'NDIT_LOGIN_CAPTCHA_LABEL' => 'Security Check',
            'NDIT_LOGIN_CAPTCHA_PLACEHOLDER' => 'Enter the answer',
            'NDIT_LOGIN_CAPTCHA_ERROR' => 'Incorrect answer. Please try again.',
            'NDIT_LOGIN_CAPTCHA_MIN' => 1,
            'NDIT_LOGIN_CAPTCHA_MAX' => 10,

            'NDIT_LOGIN_OTP_TITLE' => 'Enter Verification Code',
            'NDIT_LOGIN_OTP_SUBTITLE' => "We've sent a :length-digit code to :email",
            'NDIT_LOGIN_OTP_LABEL' => 'Verification Code',
            'NDIT_LOGIN_OTP_PLACEHOLDER' => 'Enter code',
            'NDIT_LOGIN_OTP_SUBMIT_BUTTON' => 'Verify',
            'NDIT_LOGIN_OTP_RESEND_BUTTON' => 'Resend Code',
            'NDIT_LOGIN_OTP_ERROR' => 'Invalid or expired verification code.',
            'NDIT_LOGIN_OTP_RESEND_SUCCESS' => 'A new verification code has been sent to your email.',
            'NDIT_LOGIN_OTP_MAX_RESEND_ERROR' => 'Maximum resend attempts reached. Please try logging in again.',
            'NDIT_LOGIN_OTP_BG_TITLE' => 'Almost There!',
            'NDIT_LOGIN_OTP_BG_DESCRIPTION' => 'Enter the verification code we sent to your email to complete the login process.',

            'NDIT_LOGIN_2FA_SETUP_TITLE' => 'Two Factor Authentication',
            'NDIT_LOGIN_2FA_SETUP_SUBTITLE' => 'Scan the QR code with your authenticator app.',
            'NDIT_LOGIN_2FA_CHALLENGE_TITLE' => 'Two Factor Authentication',
            'NDIT_LOGIN_2FA_CHALLENGE_SUBTITLE' => 'Enter the code from your authenticator app.',

            'NDIT_LOGIN_SOCIAL_GOOGLE' => false,
            'NDIT_LOGIN_SOCIAL_FACEBOOK' => false,
            'NDIT_LOGIN_SOCIAL_GITHUB' => false,
            'NDIT_LOGIN_SOCIAL_TWITTER' => false,
            'NDIT_LOGIN_SOCIAL_LINKEDIN' => false,
            'NDIT_LOGIN_SOCIAL_BITBUCKET' => false,
            'NDIT_LOGIN_SOCIAL_GITLAB' => false,
            'NDIT_LOGIN_SOCIAL_SLACK' => false,
            'NDIT_LOGIN_SOCIAL_DIVIDER' => 'Or continue with',

            'NDIT_LOGIN_LOCKOUT_AUTO_REDIRECT' => true,
            'NDIT_LOGIN_LOCKOUT_MESSAGE' => 'Too many failed login attempts. Please try again in :minutes minutes.',
            'NDIT_LOGIN_LOCKOUT_TITLE' => 'Account Temporarily Locked',
            'NDIT_LOGIN_LOCKOUT_SUBTITLE' => "For your security, we've temporarily locked your account.",

            'NDIT_LOGIN_EMAIL_OTP_SUBJECT' => 'Your Verification Code',
            'NDIT_LOGIN_EMAIL_PASSWORD_RESET_SUBJECT' => 'Reset Your Password',
            'NDIT_LOGIN_EMAIL_VERIFY_SUBJECT' => 'Verify Your Email Address',
            'NDIT_LOGIN_EMAIL_WELCOME_SUBJECT' => null,

            'NDIT_LOGIN_BG_TITLE' => 'Welcome Back!',
            'NDIT_LOGIN_BG_DESCRIPTION' => "Sign in to access your account and continue where you left off. We're glad to see you again.",
            'NDIT_LOGIN_REGISTER_BG_TITLE' => 'Join Us Today!',
            'NDIT_LOGIN_REGISTER_BG_DESCRIPTION' => 'Create your account and start your journey with us. It only takes a minute to get started.',
            'NDIT_LOGIN_VERIFY_EMAIL_TITLE' => 'Verify Your Email',
            'NDIT_LOGIN_VERIFY_EMAIL_SUBTITLE' => "We've sent a verification link to your email address.",
            'NDIT_LOGIN_VERIFY_EMAIL_BG_TITLE' => 'Check Your Email',
            'NDIT_LOGIN_VERIFY_EMAIL_BG_DESCRIPTION' => "We've sent a verification link to your email address. Click the link to verify your account.",
            'NDIT_LOGIN_EMAIL_NOT_VERIFIED_TITLE' => 'Email Not Verified',
            'NDIT_LOGIN_EMAIL_NOT_VERIFIED_SUBTITLE' => 'Please verify your email address to continue.',
            'NDIT_LOGIN_EMAIL_NOT_VERIFIED_BG_TITLE' => 'Email Verification Required',
            'NDIT_LOGIN_EMAIL_NOT_VERIFIED_BG_DESCRIPTION' => 'Your email address needs to be verified before you can access your account.',
            'NDIT_LOGIN_FORGOT_PASSWORD_TITLE' => 'Forgot Password?',
            'NDIT_LOGIN_FORGOT_PASSWORD_SUBTITLE' => "Enter your email and we'll send you a reset link.",
            'NDIT_LOGIN_FORGOT_PASSWORD_BG_TITLE' => 'Forgot Your Password?',
            'NDIT_LOGIN_FORGOT_PASSWORD_BG_DESCRIPTION' => "No worries! Enter your email and we'll send you a link to reset your password.",
            'NDIT_LOGIN_RESET_PASSWORD_TITLE' => 'Reset Password',
            'NDIT_LOGIN_RESET_PASSWORD_SUBTITLE' => 'Enter your new password below.',
            'NDIT_LOGIN_RESET_PASSWORD_BG_TITLE' => 'Reset Your Password',
            'NDIT_LOGIN_RESET_PASSWORD_BG_SUBTITLE' => 'Create a new secure password for your account.',
            'NDIT_LOGIN_RESET_PASSWORD_BG_DESCRIPTION' => 'Create a new secure password for your account.',

            'NDIT_DASHBOARD_FREEPIK_KEY' => null,
            'NDIT_DASHBOARD_PEXELS_KEY' => null,
            'NDIT_DASHBOARD_UNSPLASH_ACCESS_KEY' => null,
            'NDIT_DASHBOARD_PIXABAY_KEY' => null,
            'NDIT_DASHBOARD_MEDIA_MAX_SIZE' => 10240,

            'NDIT_LOGIN_PASSKEYS_ENABLED' => false,
            'NDIT_LOGIN_PASSKEYS_DIVIDER' => 'or continue with email',
            'NDIT_LOGIN_PASSKEYS_LOGIN_BUTTON' => 'Sign in with a passkey',
            'NDIT_LOGIN_PASSKEYS_SETUP_TITLE' => 'Create a Passkey',
            'NDIT_LOGIN_PASSKEYS_SETUP_SUBTITLE' => 'Set up a passkey for faster, passwordless sign-in.',
            'NDIT_LOGIN_PASSKEYS_SETUP_BUTTON' => 'Create passkey',
            'NDIT_LOGIN_PASSKEYS_ROUTE' => 'passkeys-setup',
            'NDIT_LOGIN_PASSKEYS_REMOVE_ROUTE' => 'remove-passkeys',
            'NDIT_LOGIN_PASSKEYS_REMOVE_TITLE' => 'Your Passkeys',
            'NDIT_LOGIN_PASSKEYS_REMOVE_SUBTITLE' => 'Review and remove the passkeys linked to your account.',
            'NDIT_LOGIN_PASSKEYS_REMOVE_BUTTON' => 'Remove',
            'NDIT_LOGIN_PASSKEYS_EMPTY_TEXT' => "You don't have any passkeys yet.",
            'NDIT_LOGIN_PASSKEYS_CDN' => 'https://esm.sh/@laravel/passkeys',
        ];
    }
}
