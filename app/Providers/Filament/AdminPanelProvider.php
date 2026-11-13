<?php

namespace App\Providers\Filament;

use App\Filament\Resources\Accommodations\AccommodationResource;
use App\Filament\Resources\Activities\ActivityResource;
use App\Filament\Resources\Banners\BannerResource;
use App\Filament\Resources\Categories\CategoryResource;
use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\Destinations\DestinationResource;
use App\Filament\Resources\Events\EventResource;
use App\Filament\Resources\Faqs\FaqResource;
use App\Filament\Resources\Galleries\GalleryResource;
use App\Filament\Resources\Itineraries\ItineraryResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Restaurants\RestaurantResource;
use App\Filament\Resources\SitePages\PageResource;
use App\Filament\Resources\Trails\TrailResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\Setting;
use App\Support\CloudinaryImageStorage;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->font('Kantumruy Pro')
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => <<<'HTML'
                    <style>
                        /* ---------- Sidebar shell ---------- */
                        .fi-sidebar {
                            background: linear-gradient(180deg, #12362b 0%, #0e2b22 100%);
                            border-inline-end: 1px solid rgb(255 255 255 / 6%);
                        }
                        .fi-sidebar-header {
                            border: 0;
                            padding-block: .5rem;
                            background: transparent;
                        }
                        .fi-sidebar-header .fi-logo,
                        .fi-sidebar .fi-logo {
                            color: #f3e8cf;
                            font-weight: 700;
                            letter-spacing: .01em;
                        }
                        .fi-sidebar-nav {
                            padding-inline: .75rem;
                            scrollbar-width: thin;
                            scrollbar-color: rgb(255 255 255 / 16%) transparent;
                        }
                        .fi-sidebar-nav::-webkit-scrollbar { width: 6px; }
                        .fi-sidebar-nav::-webkit-scrollbar-thumb {
                            background: rgb(255 255 255 / 16%);
                            border-radius: 999px;
                        }
                        .fi-sidebar-nav-groups {
                            gap: .35rem;
                            padding-block: .5rem;
                        }

                        /* ---------- Group headings ---------- */
                        .fi-sidebar-group + .fi-sidebar-group { margin-top: .35rem; }
                        .fi-sidebar-group-btn { padding-inline: .55rem; }
                        .fi-sidebar-group-label {
                            color: #93b8a6 !important;
                            font-size: .72rem;
                            font-weight: 600;
                            line-height: 1.6;
                        }
                        .fi-sidebar-group-collapse-btn,
                        .fi-sidebar-group-btn > .fi-icon-btn {
                            color: #7ea595 !important;
                        }
                        .fi-sidebar-group-collapse-btn:hover,
                        .fi-sidebar-group-btn > .fi-icon-btn:hover {
                            background: rgb(255 255 255 / 8%);
                            color: #e6c66f !important;
                        }

                        /* ---------- Navigation items ---------- */
                        .fi-sidebar-item {
                            margin-block: 1px;
                        }
                        .fi-sidebar-item-btn {
                            border-radius: .7rem;
                            padding-block: .55rem;
                            color: #e6efe9 !important;
                            transition: background .15s ease, color .15s ease;
                        }
                        .fi-sidebar-item-icon { color: #a9c8b6 !important; }
                        .fi-sidebar-item-label {
                            color: inherit !important;
                            font-weight: 500;
                            line-height: 1.6;
                        }
                        .fi-sidebar-item-btn:hover {
                            background: rgb(255 255 255 / 8%);
                            color: #ffffff !important;
                        }
                        .fi-sidebar-item-btn:hover .fi-sidebar-item-icon { color: #e6c66f !important; }
                        .fi-sidebar-item-btn:focus-visible {
                            outline: 2px solid #c9a24b;
                            outline-offset: 2px;
                        }

                        /* ---------- Active item ---------- */
                        .fi-sidebar-item.fi-active > .fi-sidebar-item-btn,
                        .fi-sidebar-item-active > .fi-sidebar-item-btn,
                        .fi-sidebar-item-active a {
                            background: linear-gradient(90deg, rgb(201 162 75 / 26%), rgb(201 162 75 / 6%));
                            box-shadow: inset 3px 0 0 #c9a24b;
                            color: #f7e8bf !important;
                        }
                        .fi-sidebar-item.fi-active .fi-sidebar-item-icon,
                        .fi-sidebar-item-active .fi-sidebar-item-icon { color: #e6c66f !important; }
                        .fi-sidebar-item.fi-active .fi-sidebar-item-label,
                        .fi-sidebar-item-active .fi-sidebar-item-label { color: #f9edcb !important; }

                        /* ---------- Badges ---------- */
                        .fi-sidebar-item-badge-ctn .fi-badge {
                            background: rgb(201 162 75 / 22%) !important;
                            color: #f2dca6 !important;
                            font-weight: 600;
                        }

                        /* ---------- Topbar & surfaces ---------- */
                        html:not(.dark) .fi-topbar {
                            background-color: rgb(255 255 255 / 96%);
                            backdrop-filter: blur(14px);
                            border-bottom: 1px solid rgb(18 54 43 / 8%);
                        }
                        html.dark .fi-topbar {
                            background-color: rgb(12 12 14 / 92%);
                            backdrop-filter: blur(14px);
                            border-bottom: 1px solid rgb(255 255 255 / 6%);
                        }
                        .fi-section,
                        .fi-wi {
                            border-radius: 1rem;
                            box-shadow: 0 7px 24px rgb(22 42 31 / 5%);
                        }

                        /* ---------- Admin login ---------- */
                        .fi-simple-layout {
                            display: flex;
                            min-height: 100svh;
                            align-items: center;
                            justify-content: center;
                            padding: 1.5rem;
                            background: #f4f6f5;
                            color-scheme: light;
                        }
                        .fi-simple-main-ctn {
                            display: flex;
                            width: 100%;
                            align-items: center;
                            justify-content: center;
                        }
                        .fi-simple-main {
                            width: min(100%, 28rem);
                            margin: 0;
                            padding: 2.5rem;
                            border: 1px solid #e1e7e3;
                            border-top: 3px solid #1f4d3a;
                            border-radius: .75rem;
                            background: #fff;
                            box-shadow: 0 12px 32px rgb(27 48 37 / 7%);
                        }
                        .fi-simple-header {
                            align-items: flex-start;
                            gap: 1.25rem;
                            margin-bottom: 2rem;
                        }
                        .fi-simple-header .fi-logo {
                            max-width: 12rem;
                            object-fit: contain;
                            object-position: left center;
                        }
                        .fi-simple-header-heading {
                            margin-top: .25rem;
                            color: #1b2b22;
                            font-size: 1.65rem;
                            font-weight: 700;
                            line-height: 1.5;
                        }
                        .fi-simple-header-subheading {
                            margin-top: .35rem;
                            color: #66736b;
                            font-size: .95rem;
                            line-height: 1.65;
                        }
                        .fi-sc-form { gap: 1.1rem; }
                        .fi-input-wrp {
                            min-height: 2.9rem;
                            border-radius: .5rem;
                            background: #fff;
                        }
                        .fi-input-wrp:focus-within {
                            border-color: #1f4d3a;
                            box-shadow: 0 0 0 3px rgb(31 77 58 / 12%);
                        }
                        .fi-btn {
                            min-height: 2.9rem;
                            border-radius: .5rem;
                            font-weight: 600;
                        }
                        html.dark .fi-simple-layout {
                            background: #f4f6f5;
                        }
                        html.dark .fi-simple-main {
                            border-color: #e1e7e3;
                            border-top-color: #1f4d3a;
                            background: #fff;
                            box-shadow: 0 12px 32px rgb(27 48 37 / 7%);
                        }
                        html.dark .fi-simple-header-heading { color: #1b2b22; }
                        html.dark .fi-simple-header-subheading { color: #66736b; }
                        @media (max-width: 640px) {
                            .fi-simple-layout { padding: 1rem; }
                            .fi-simple-main {
                                padding: 1.75rem 1.35rem;
                                border-radius: .65rem;
                            }
                            .fi-simple-header { margin-bottom: 1.5rem; }
                            .fi-simple-header-heading { font-size: 1.45rem; }
                        }
                    </style>
                    HTML,
            )
            ->login()
            ->brandLogo(fn (): ?string => $this->brandLogoUrl())
            ->brandLogoHeight('2.5rem')
            ->brandName('ព្រៃ · ប្រព័ន្ធគ្រប់គ្រង')
            ->colors([
                'primary' => Color::hex('#1f4d3a'),
            ])
            ->navigationGroups([
                __('admin.groups.content'),
                __('admin.groups.publishing'),
                __('admin.groups.system'),
            ])
            ->resources([
                CategoryResource::class,
                DestinationResource::class,
                TrailResource::class,
                ActivityResource::class,
                AccommodationResource::class,
                RestaurantResource::class,
                ItineraryResource::class,
                GalleryResource::class,
                PostResource::class,
                EventResource::class,
                FaqResource::class,
                PageResource::class,
                BannerResource::class,
                UserResource::class,
                ContactMessageResource::class,
            ])
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->plugins([
                FilamentShieldPlugin::make(),
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }

    private function brandLogoUrl(): ?string
    {
        $logo = Setting::get('logo');

        if (! is_string($logo) || trim($logo) === '') {
            return null;
        }

        return app(CloudinaryImageStorage::class)->url($logo);
    }
}
