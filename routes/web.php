<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\WorkshopConsultantController;
use App\Http\Controllers\ShowroomController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\McpController;
use App\Http\Controllers\McpOAuthController;
use App\Http\Controllers\Admin\AdminMcpController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminAnalyticsController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\Admin\AdminGalleryController;
use App\Http\Controllers\Admin\AdminArticleController;
use App\Http\Controllers\Admin\AdminClientController;
use App\Http\Controllers\Admin\AdminWaController;
use App\Http\Controllers\Admin\AdminTestimonialController;
use App\Http\Controllers\Admin\AdminLeadController;
use App\Http\Controllers\Admin\AdminServiceCategoryController;
use App\Http\Controllers\Admin\AdminHeroSlideController;
use App\Http\Controllers\Admin\AdminPageManagementController;
use App\Http\Controllers\Admin\AdminRoleController;
use App\Http\Controllers\Admin\AdminEquipmentController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['track.pageview'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/about', [AboutController::class, 'index'])->name('about');

    // Products & Categories (Indonetwork-compatible canonical URLs)
    Route::get('/products', [ServiceController::class, 'index'])->name('products');
    Route::get('/product', [ServiceController::class, 'index'])->name('products.alt');
    Route::get('/api/products/search', [ServiceController::class, 'searchJson'])->name('api.products.search');
    Route::get('/k/{slug}', function ($slug) { return redirect()->route('products.category', $slug, 301); });
    Route::get('/product/{slug}', [ServiceController::class, 'show'])->name('products.show');

    // Category page at /products/{slug} (200 OK, preserves Indonetwork ranking URLs)
    Route::get('/products/{slug}', function ($slug) {
        if (\App\Models\ServiceCategory::where('slug', $slug)->exists()) {
            return app(ServiceController::class)->category($slug);
        }
        return redirect()->route('products.show', $slug, 301);
    })->name('products.category');

    // Legacy redirects
    Route::get('/services', function () { return redirect()->route('products', [], 301); });
    Route::get('/services/{slug}', function ($slug) { return redirect()->route('products.show', $slug, 301); });

    // Indonesian language route 301 redirects to eliminate 404s
    Route::get('/tentang-kami', function () { return redirect()->route('about', [], 301); });
    Route::get('/tentang', function () { return redirect()->route('about', [], 301); });
    Route::get('/layanan', function () { return redirect()->route('products', [], 301); });
    Route::get('/layanan/{slug}', function ($slug) { return redirect()->route('products.show', $slug, 301); });
    Route::get('/galeri', function () { return redirect()->route('gallery', [], 301); });
    Route::get('/galeri/{slug}', function ($slug) { return redirect()->route('gallery.show', $slug, 301); });
    Route::get('/artikel', function () { return redirect()->route('articles', [], 301); });
    Route::get('/artikel/{slug}', function ($slug) { return redirect()->route('articles.show', $slug, 301); });
    Route::get('/kontak', function () { return redirect()->route('contact', [], 301); });

    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
    Route::get('/gallery/{slug}', [GalleryController::class, 'show'])->name('gallery.show');
    Route::get('/equipment', [EquipmentController::class, 'index'])->name('equipment');
    Route::get('/equipments', function () { return redirect()->route('equipment', [], 301); });
    Route::get('/articles', [ArticleController::class, 'index'])->name('articles');
    Route::get('/articles/{slug}', [ArticleController::class, 'show'])->name('articles.show');
    Route::get('/konsultan-bengkel', [WorkshopConsultantController::class, 'index'])->name('workshop.consultant');
    Route::get('/konsultan-bengkel/rekomendasi', [WorkshopConsultantController::class, 'recommend'])->name('workshop.consultant.recommend');
    Route::get('/kalkulator-bengkel', function () { return redirect()->route('workshop.consultant', [], 301); });

    Route::get('/3d-showroom', [ShowroomController::class, 'index'])->name('showroom.3d');
    Route::get('/api/showroom/catalog', [ShowroomController::class, 'catalogJson'])->name('api.showroom.catalog');
    Route::get('/virtual-showroom', function () { return redirect()->route('showroom.3d', [], 301); });
    Route::get('/showroom', function () { return redirect()->route('showroom.3d', [], 301); });
    Route::get('/showroom/index.html', function () { return redirect()->route('showroom.3d', [], 301); });

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
    Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

    // Legal: Terms & Privacy Policy
    Route::get('/terms-and-conditions', [LegalController::class, 'terms'])->name('legal.terms');
    Route::get('/terms', function() { return redirect()->route('legal.terms', [], 301); });
    Route::get('/privacy-policy', [LegalController::class, 'privacy'])->name('legal.privacy');
    Route::get('/privacy', function() { return redirect()->route('legal.privacy', [], 301); });
});

// 3D Showroom Binary GLB Asset Streaming (works both locally and when Hostinger public_html is separate from base_path('public'))
Route::get('/3d-showroom/assets/{file}', [ShowroomController::class, 'asset'])
    ->where('file', '[A-Za-z0-9._-]+')
    ->name('showroom.asset');
Route::get('/showroom/{file}', [ShowroomController::class, 'asset'])
    ->where('file', '[A-Za-z0-9._-]+\.glb');

// Lead / Request Order (AJAX - no page tracking)
Route::post('/request-order', [LeadController::class, 'store'])->name('lead.store');
Route::post('/request-order-wa', [LeadController::class, 'waRedirect'])->name('lead.wa_redirect');

// sitemap.xml — dynamic, includes all products/categories/articles from DB
Route::get('/sitemap.xml', [SitemapController::class, 'xml'])->name('sitemap');

// robots.txt & llms.txt — served as static files from public/ by Apache

// Public maintenance/debug routes removed for security (use Artisan CLI).

// Tracking endpoint
Route::post('/track/ux-step', [TrackingController::class, 'trackUxStep'])->name('track.ux_step');
Route::post('/track/{type}', [TrackingController::class, 'track'])->name('track');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::middleware(['admin.auth'])->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

        Route::get('/analytics', [AdminAnalyticsController::class, 'index'])->name('admin.analytics');
        Route::get('/analytics/data', [AdminAnalyticsController::class, 'data'])->name('admin.analytics.data');
        Route::get('/analytics/boundary', [AdminAnalyticsController::class, 'boundary'])->name('admin.analytics.boundary');
        Route::get('/analytics/realtime', [AdminAnalyticsController::class, 'realtime'])->name('admin.analytics.realtime');
        Route::get('/analytics/export/xls', [AdminAnalyticsController::class, 'exportXls'])->name('admin.analytics.export_xls');
        Route::get('/analytics/export/pdf', [AdminAnalyticsController::class, 'exportPdf'])->name('admin.analytics.export_pdf');
        Route::get('/analytics/ux-data', [AdminAnalyticsController::class, 'uxData'])->name('admin.analytics.ux_data');
        Route::post('/analytics/ux-prune', [AdminAnalyticsController::class, 'uxPrune'])->name('admin.analytics.ux_prune');
        Route::get('/analytics/ux-pdf', [AdminAnalyticsController::class, 'uxPdf'])->name('admin.analytics.ux_pdf');

        Route::get('/settings', [AdminSettingsController::class, 'index'])->name('admin.settings');
        Route::post('/settings', [AdminSettingsController::class, 'update'])->name('admin.settings.update');
        Route::get('/page-management', [AdminPageManagementController::class, 'index'])->name('admin.page_management');
        Route::match(['post', 'put'], '/page-management', [AdminPageManagementController::class, 'update'])->name('admin.page_management.update');
        Route::match(['post', 'put'], '/page-management/update', [AdminPageManagementController::class, 'update'])->name('admin.page-management.update');
        Route::post('upload-image', [\App\Http\Controllers\Admin\AdminUploadController::class, 'uploadImage'])->name('admin.upload.image');
        Route::post('upload-image-url', [\App\Http\Controllers\Admin\AdminUploadController::class, 'fetchExternalImage'])->name('admin.upload.image_url');
        Route::post('clean-hotlinks', [\App\Http\Controllers\Admin\AdminUploadController::class, 'cleanHotlinks'])->name('admin.clean.hotlinks');

        // Leads / Inquiries
        Route::get('/leads/export', [AdminLeadController::class, 'export'])->name('admin.leads.export');
        Route::get('/leads/export-pdf', [AdminLeadController::class, 'exportPdf'])->name('admin.leads.export_pdf');
        Route::post('/leads/mark-read', [AdminLeadController::class, 'markAllRead'])->name('admin.leads.mark_read');
        Route::get('/leads', [AdminLeadController::class, 'index'])->name('admin.leads.index');
        Route::get('/leads-alias', [AdminLeadController::class, 'index'])->name('admin.leads');
        Route::get('/leads/{lead}', [AdminLeadController::class, 'show'])->name('admin.leads.show');
        Route::post('/leads/{lead}/status', [AdminLeadController::class, 'updateStatus'])->name('admin.leads.status');
        Route::post('/leads/{lead}/notes', [AdminLeadController::class, 'updateNote'])->name('admin.leads.notes');
        Route::delete('/leads/{lead}', [AdminLeadController::class, 'destroy'])->name('admin.leads.destroy');

        // Products (admin uses "services" internally for backward compat)
        Route::get('services/template', [AdminServiceController::class, 'downloadTemplate'])->name('admin.services.template');
        Route::post('services/import', [AdminServiceController::class, 'importCsv'])->name('admin.services.import');
        Route::resource('services', AdminServiceController::class)->names([
            'index'   => 'admin.services.index',   'create'  => 'admin.services.create',
            'store'   => 'admin.services.store',    'show'    => 'admin.services.show',
            'edit'    => 'admin.services.edit',     'update'  => 'admin.services.update',
            'destroy' => 'admin.services.destroy',
        ]);

        Route::resource('gallery', AdminGalleryController::class)->names([
            'index'   => 'admin.gallery.index',   'create'  => 'admin.gallery.create',
            'store'   => 'admin.gallery.store',   'show'    => 'admin.gallery.show',
            'edit'    => 'admin.gallery.edit',    'update'  => 'admin.gallery.update',
            'destroy' => 'admin.gallery.destroy',
        ]);

        Route::post('articles/authors/update', [AdminArticleController::class, 'updateAuthor'])->name('admin.articles.authors.update');
        Route::post('articles/authors/delete', [AdminArticleController::class, 'deleteAuthor'])->name('admin.articles.authors.delete');
        Route::post('articles/categories/update', [AdminArticleController::class, 'updateCategory'])->name('admin.articles.categories.update');
        Route::post('articles/categories/delete', [AdminArticleController::class, 'deleteCategory'])->name('admin.articles.categories.delete');

        Route::resource('articles', AdminArticleController::class)->names([
            'index'   => 'admin.articles.index',   'create'  => 'admin.articles.create',
            'store'   => 'admin.articles.store',   'show'    => 'admin.articles.show',
            'edit'    => 'admin.articles.edit',    'update'  => 'admin.articles.update',
            'destroy' => 'admin.articles.destroy',
        ]);

        Route::resource('clients', AdminClientController::class)->names([
            'index'   => 'admin.clients.index',   'create'  => 'admin.clients.create',
            'store'   => 'admin.clients.store',   'show'    => 'admin.clients.show',
            'edit'    => 'admin.clients.edit',    'update'  => 'admin.clients.update',
            'destroy' => 'admin.clients.destroy',
        ]);

        Route::resource('testimonials', AdminTestimonialController::class)->names([
            'index'   => 'admin.testimonials.index',   'create'  => 'admin.testimonials.create',
            'store'   => 'admin.testimonials.store',   'show'    => 'admin.testimonials.show',
            'edit'    => 'admin.testimonials.edit',    'update'  => 'admin.testimonials.update',
            'destroy' => 'admin.testimonials.destroy',
        ]);

        Route::get('/wa-settings', [AdminWaController::class, 'index'])->name('admin.wa.index');
        Route::get('/wa', [AdminWaController::class, 'index'])->name('admin.wa');
        Route::post('/wa-settings', [AdminWaController::class, 'update'])->name('admin.wa.update');
        Route::post('/wa-settings/add', [AdminWaController::class, 'store'])->name('admin.wa.store');
        Route::delete('/wa-settings/{id}', [AdminWaController::class, 'destroy'])->name('admin.wa.destroy');

        // Product Categories
        Route::resource('service-categories', AdminServiceCategoryController::class)->names([
            'index'   => 'admin.service-categories.index',
            'create'  => 'admin.service-categories.create',
            'store'   => 'admin.service-categories.store',
            'edit'    => 'admin.service-categories.edit',
            'update'  => 'admin.service-categories.update',
            'destroy' => 'admin.service-categories.destroy',
        ])->except(['show']);

        Route::resource('hero-slides', AdminHeroSlideController::class)->names([
            'index'   => 'admin.hero_slides.index',   'create'  => 'admin.hero_slides.create',
            'store'   => 'admin.hero_slides.store',   'show'    => 'admin.hero_slides.show',
            'edit'    => 'admin.hero_slides.edit',    'update'  => 'admin.hero_slides.update',
            'destroy' => 'admin.hero_slides.destroy',
        ]);

        // Roles & Admin User Management
        Route::get('/roles', [AdminRoleController::class, 'index'])->name('admin.roles.index');
        Route::get('/roles-alias', [AdminRoleController::class, 'index'])->name('admin.roles');
        Route::post('/roles', [AdminRoleController::class, 'store'])->name('admin.roles.store');
        Route::put('/roles/{user}', [AdminRoleController::class, 'update'])->name('admin.roles.update');
        Route::post('/roles/{user}/change-password', [AdminRoleController::class, 'changePassword'])->name('admin.roles.change_password');
        Route::delete('/roles/{user}', [AdminRoleController::class, 'destroy'])->name('admin.roles.destroy');

        // Equipment CRUD
        Route::resource('equipment', AdminEquipmentController::class)->names([
            'index'   => 'admin.equipment.index',
            'create'  => 'admin.equipment.create',
            'store'   => 'admin.equipment.store',
            'edit'    => 'admin.equipment.edit',
            'update'  => 'admin.equipment.update',
            'destroy' => 'admin.equipment.destroy',
        ])->except(['show']);

        // MCP Integration (Super Admin Only — enforced in AdminMcpController)
        Route::get('/mcp', [AdminMcpController::class, 'index'])->name('admin.mcp.index');
        Route::post('/mcp/settings', [AdminMcpController::class, 'updateSettings'])->name('admin.mcp.settings');
        Route::post('/mcp/tokens', [AdminMcpController::class, 'storeToken'])->name('admin.mcp.tokens.store');
        Route::post('/mcp/tokens/{token}/toggle', [AdminMcpController::class, 'toggleToken'])->name('admin.mcp.tokens.toggle');
        Route::delete('/mcp/tokens/{token}', [AdminMcpController::class, 'destroyToken'])->name('admin.mcp.tokens.destroy');
        Route::delete('/mcp/sessions/{session}', [AdminMcpController::class, 'revokeSession'])->name('admin.mcp.sessions.revoke');
    });
});

// MCP OAuth 2.0 + PKCE Discovery & Authorization (for Gemini & Claude Web Connectors)
Route::get('/.well-known/oauth-protected-resource', [McpOAuthController::class, 'protectedResource']);
Route::get('/.well-known/oauth-protected-resource/mcp', [McpOAuthController::class, 'protectedResource']);
Route::get('/.well-known/oauth-authorization-server', [McpOAuthController::class, 'authorizationServer']);
Route::post('/oauth/register', [McpOAuthController::class, 'register']);
Route::get('/oauth/authorize', [McpOAuthController::class, 'showAuthorize']);
Route::post('/oauth/authorize', [McpOAuthController::class, 'approveAuthorize']);
Route::post('/oauth/token', [McpOAuthController::class, 'token']);

// MCP Streamable HTTP / JSON-RPC 2.0 Endpoint (Claude & Gemini)
Route::get('/mcp', [McpController::class, 'info'])->name('mcp.info');
Route::post('/mcp', [McpController::class, 'handle'])->name('mcp.handle');

// Legacy root-level category slug redirect -> canonical /products/{slug}
Route::middleware(['track.pageview'])->group(function () {
    Route::get('/{slug}', function ($slug) {
        if (\App\Models\ServiceCategory::where('slug', $slug)->exists()) {
            return redirect()->route('products.category', $slug, 301);
        }
        abort(404);
    })->where('slug', '[a-z0-9\-]+')->name('products.category.legacy');
});
