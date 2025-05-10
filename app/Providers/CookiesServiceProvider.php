<?php

namespace App\Providers;

use App\Settings\Site;
use Whitecube\LaravelCookieConsent\Consent;
use Whitecube\LaravelCookieConsent\CookiesServiceProvider as ServiceProvider;
use Whitecube\LaravelCookieConsent\Facades\Cookies;

class CookiesServiceProvider extends ServiceProvider
{
    /**
     * Define the cookies users should be aware of.
     */
    protected function registerCookies(): void
    {
        Cookies::category(key: 'advertising');
        Cookies::category(key: 'functional');

        Cookies::essentials()
            ->session()
            ->csrf()
            ->cookie(function ($cookie){
                $cookie->name('consent')
                    ->duration(60*24*365)
                    ->accepted(function(Consent $consent) {
                        $consent->script("<script src='" . asset("js/cookies-consent.js") ."?v=" . time() . "' async></script>");
                    });
            });

        Cookies::analytics()
            ->google(
                id: app(Site::class)->google_analytics_code,
            )
            ->cookie(function ($cookie){
                $cookie->name('CLID')
                    ->description(__('cookies.CLID_DESCRIPTION'))
                    ->duration(60*24*365)
                    ->domain('www.clarity.ms');

            })
            ->cookie(function ($cookie){
                $cookie->name('_clck')
                    ->description(__('cookies.CLCK_DESCRIPTION'))
                    ->duration(60*24*365);
            })
            ->cookie(function ($cookie){
                $cookie->name('_fbp')
                    ->description(__('cookies.FBP_DESCRIPTION'))
                    ->duration(60*6*365);
            })
            ->cookie(function ($cookie){
                $cookie->name('_uetsid')
                    ->description(__('cookies.UETSID_DESCRIPTION'))
                    ->duration(60*24);
            })
            ->cookie(function ($cookie){
                $cookie->name('_uetvid')
                    ->description(__('cookies.UETVID_DESCRIPTION'))
                    ->duration(60*24*365);
            })
            ->cookie(function ($cookie){
                $cookie->name('MUID')
                    ->description(__('cookies.MUID_DESCRIPTION'))
                    ->duration(60*24*365)
                    ->domain('.bing.com');
            })
            ->cookie(function ($cookie){
                $cookie->name('_clsk')
                    ->description(__('cookies.CLSK_DESCRIPTION'))
                    ->duration(60*24);
            })
            ->cookie(function ($cookie){
                $cookie->name('MR')
                    ->description(__('cookies.MR_DESCRIPTION'))
                    ->duration(60*24*7)
                    ->domain('.c.bing.com');
            })
            ->cookie(function ($cookie){
                $cookie->name('SRM_B')
                    ->description(__('cookies.SRM_DESCRIPTION'))
                    ->duration(60*24*365)
                    ->domain('.c.bing.com');
            })
            ->cookie(function ($cookie){
                $cookie->name('SM')
                    ->description(__('cookies.SM_DESCRIPTION'))
                    ->domain('.c.clarity.ms')
                    ->duration(60);
            })
            ->cookie(function ($cookie){
                $cookie->name('MUID')
                    ->description(__('cookies.MUID_DESCRIPTION'))
                    ->domain('.clarity.ms')
                    ->duration(60*24*365);
            })
            ->cookie(function ($cookie){
                $cookie->name('ANONCHK')
                    ->description(__('cookies.ANONCHK_DESCRIPTION'))
                    ->domain('.c.bing.com')
                    ->duration(10);
            });


        Cookies::advertising()
            ->cookie(function ($cookie) {
                $cookie->name('bcookie')
                    ->description(__("cookies.BCOOKIE_DESCRIPTION"))
                    ->duration(60*12*365)
                    ->domain('.linkedin.com')
                    ->accepted(function (Consent $consent){
//                        $consent->script('<script type="text/javascript">
//                            _linkedin_partner_id = "{{$linked_in_partner_id}}";
//                            window._linkedin_data_partner_ids = window._linkedin_data_partner_ids || [];
//                            window._linkedin_data_partner_ids.push(_linkedin_partner_id);
//                        </script>')->script('<script type="text/javascript">
//                            (function(l) {
//                                if (!l){window.lintrk = function(a,b){window.lintrk.q.push([a,b])};
//                                    window.lintrk.q=[]}
//                                var s = document.getElementsByTagName("script")[0];
//                                var b = document.createElement("script");
//                                b.type = "text/javascript";b.async = true;
//                                b.src = "https://snap.licdn.com/li.lms-analytics/insight.min.js";
//                                s.parentNode.insertBefore(b, s);})(window.lintrk);
//                        </script>')->script('<noscript>
//                            <img height="1" width="1" style="display:none;" alt="" src="https://px.ads.linkedin.com/collect/?pid={{$linked_in_partner_id}}&fmt=gif" />
//                        </noscript>');
                    });
            })
            ->cookie(function ($cookie) {
                $cookie->name('muc_ads')
                    ->domain('.t.co')
                    ->description(__('cookies.muc_ads_DESCRIPTION'))
                    ->duration(60 * 24 * 365 + 60 * 24 * 30 + 60 * 24 * 4);
            })
            ->cookie(function ($cookie){
                $cookie->name('guest_id_marketing')
                    ->domain('.twitter.com')
                    ->description(__('cookies.guest_id_marketing_DESCRIPTION'))
                    ->duration(60*24*365 + 60*24*30 + 60*24*4);
            })
            ->cookie(function ($cookie){
                $cookie->name('guest_id_ads')
                    ->domain('.twitter.com')
                    ->description(__('cookies.guest_id_ads_DESCRIPTION'))
                    ->duration(60*24*365 + 60*24*30 + 60*24*4);
            })
            ->cookie(function ($cookie){
                $cookie->name('personalization_id')
                    ->domain('.twitter.com')
                    ->description(__('cookies.personalization_id_DESCRIPTION'))
                    ->duration(60*24*365 + 60*24*30 + 60*24*4);
            })
            ->cookie(function ($cookie){
                $cookie->name('guest_id')
                    ->domain('.twitter.com')
                    ->description(__('cookies.guest_id_DESCRIPTION'))
                    ->duration(60*24*365 + 60*24*30 + 60*24*4);
            })
            ->cookie(function ($cookie){
                $cookie->name('yt.innertube::requests')
                    ->domain('youtube.com')
                    ->description(__('cookies.yt_innertube_requests_DESCRIPTION'))
                    ->duration(60*24*365);
            })
            ->cookie(function ($cookie){
                $cookie->name('yt.innertube::nextId')
                    ->domain('youtube.com')
                    ->description(__('cookies.yt_innertube_next_id_DESCRIPTION'))
                    ->duration(60*24*365);
            })
            ->cookie(function ($cookie) {
                $cookie->name('li_gc')
                    ->description(__("cookies.LI_GC_DESCRIPTION"))
                    ->duration(60*12*365)
                    ->domain('.linkedin.com');
            })
            ->cookie(function ($cookie) {
                $cookie->name('lidc')
                    ->description(__("cookies.LIDC_DESCRIPTION"))
                    ->duration(60*24)
                    ->domain('.linkedin.com');
            });

        Cookies::functional()
            ->cookie(function ($cookie) {
                $cookie->name('yt-remote-device-id')
                    ->description(__("cookies.yt-remote-device-id_DESCRIPTION"))
                    ->domain('youtube.com')
                    ->duration(60*24*365);
            })
            ->cookie(function ($cookie) {
                $cookie->name('ytidb::LAST_RESULT_ENTRY_KEY')
                    ->description(__("cookies.ytidb_LAST_RESULT_ENTRY_KEY_DESCRIPTION"))
                    ->domain('youtube.com')
                    ->duration(60*24*365);
            })
            ->cookie(function ($cookie) {
                $cookie->name('yt-remote-connected-devices')
                    ->description(__("cookies.yt-remote-connected-devices_DESCRIPTION"))
                    ->domain('youtube.com')
                    ->duration(60*24*365);
            })
            ->cookie(function ($cookie) {
                $cookie->name('yt-remote-session-app')
                    ->description(__("cookies.yt-remote-session-app_DESCRIPTION"))
                    ->domain('youtube.com')
                    ->duration(60*24*365);
            })
            ->cookie(function ($cookie) {
                $cookie->name('yt-remote-cast-installed')
                    ->description(__("cookies.yt-remote-cast-installed_DESCRIPTION"))
                    ->domain('youtube.com')
                    ->duration(60*24*365);
            })
            ->cookie(function ($cookie) {
                $cookie->name('yt-remote-session-name')
                    ->description(__("cookies.yt-remote-session-name_DESCRIPTION"))
                    ->domain('youtube.com')
                    ->duration(60*24*365);
            })
            ->cookie(function ($cookie) {
                $cookie->name('yt-remote-fast-check-period')
                    ->description(__("cookies.yt-remote-fast-check-period_DESCRIPTION"))
                    ->domain('youtube.com')
                    ->duration(60*24*365);
            });

    }
}
