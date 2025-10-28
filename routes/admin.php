<?php


use Illuminate\Support\Facades\Route;


Route::get('/dashboard', function () {
    return redirect('/services');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {


        //Manage Admin Profile
        Route::get('/change-password', [\App\Http\Controllers\Admin\ProfileController::class, 'change_password']);
        Route::post('/update-password', [\App\Http\Controllers\Admin\ProfileController::class, 'update_password'])->name('update.password');


        //Manage Services
        Route::prefix('services')->controller(\App\Http\Controllers\Admin\ServiceController::class)->group(function () {
            Route::get('/', 'index')->name('service.index');
            Route::get('/create', 'create')->name('service.create');
            Route::post('/store',  'store')->name('service.store');
            Route::get('/edit/{id}',  'edit')->name('service.edit');
            Route::put('/update/{id}', 'update')->name('service.update');
            Route::post('/delete/{id}','delete')->name('service.delete');
        });

        //Manage Cms
        Route::prefix('cms')->controller(\App\Http\Controllers\Admin\CmsController::class)->group(function () {
            Route::get('/home', 'editHomePage')->name('cms.home.edit');
            Route::post('/home', 'updateHomePage')->name('cms.home.update');
            Route::get('/about', 'editAboutPage')->name('cms.about.edit');
            Route::post('/about', 'updateAboutPage')->name('cms.about.update');
            Route::get('/career', 'editCareersPage')->name('cms.career.edit');
            Route::post('/career', 'updateCareersPage')->name('cms.career.update');
            Route::get('/contact', 'editContactPage')->name('cms.contact.edit');
            Route::post('/contact', 'updateContactPage')->name('cms.contact.update');

            Route::get('/service/{service}', 'editServicePage')->name('cms.service.edit');
            Route::post('/service/{serviceId}', 'updateServicePage')->name('cms.service.update');
        });

        //Manage Banner Images
        Route::prefix('banners')->controller(\App\Http\Controllers\Admin\BannerController::class)->group(function () {
            Route::get('/','index')->name('banner.index');
            Route::get('/create', 'create');
            Route::post('/store','store')->name('banner.create');
            Route::get('/edit/{id}','edit');
            Route::post('/update', 'update')->name('banner.update');
            Route::post('/delete', 'delete')->name('banner.delete');
        });

        // Manege Phone Number
        Route::prefix('phone-number-and-email')->controller(\App\Http\Controllers\Admin\PhoneController::class)->group(function () {
            Route::get('/create', 'create');
            Route::post('/store',  'store')->name('phone.create');
            Route::get('/edit', 'edit')->name('phone.edit');
            Route::post('/update', 'update')->name('phone.update');
        });

        // Manege Email
        Route::prefix('email')->controller(\App\Http\Controllers\Admin\EmailController::class)->group(function () {
            Route::get('/edit',  'edit')->name('email.edit');
            Route::post('/update','update')->name('email.update');
        });

        // Manege Faqs
        Route::prefix('faqs')->controller(\App\Http\Controllers\Admin\FaqController::class)->group(function () {
            Route::get('/', 'index')->name('faq.index');
            Route::get('/create', 'create')->name('faq.create');
            Route::post('/store', 'store')->name('faq.store');
            Route::get('/edit/{faq}', 'edit')->name('faq.edit');
            Route::put('/update/{faq}',  'update')->name('faq.update');
            Route::post('/delete/{faq}',  'destroy')->name('faq.delete');
        });

        //Manage Location
        Route::prefix('location')->controller(\App\Http\Controllers\Admin\LocationController::class)->group(function () {
            Route::get('/',  'manageLocation')->name('manage.location');
            Route::get('/create',  'addLocation')->name('add.location');
            Route::post('/add', 'createLocation')->name('location.add');
            Route::post('/update', 'updateLocation')->name('location.update');
        });


        // Contact Us Submission
        Route::prefix('service-contact-us')->controller(\App\Http\Controllers\Admin\ContactUsController::class)->group(function () {
            Route::get('/',  'index')->name('service.contact-us');
            Route::get('/create',  'store');
            Route::post('/delete','delete')->name('contact.delete');
        });

        //Manage Testimonials
        Route::prefix('testimonials')->controller(\App\Http\Controllers\Admin\TestimonialController::class)->group(function () {
            Route::get('/',  'index')->name('testimonials.index');
            Route::get('/create','create')->name('testimonials.create');
            Route::post('/store','store')->name('testimonials.store');
            Route::get('/edit/{testimonial}','edit')->name('testimonials.edit');
            Route::put('/update/{testimonial}','update')->name('testimonials.update');
            Route::delete('/delete/{testimonial}','destroy')->name('testimonials.destroy');
        });

        //Manage Brands
        Route::prefix('brands')->controller(\App\Http\Controllers\Admin\TrustedBrandController::class)->group(function () {
            Route::get('/',  'index')->name('brands.index');
            Route::get('/create','create')->name('brands.create');
            Route::post('/store','store')->name('brands.store');
            Route::get('/edit/{brand}','edit')->name('brands.edit');
            Route::put('/update/{brand}','update')->name('brands.update');
            Route::delete('/delete/{brands}','destroy')->name('brands.destroy');
        });

    //Manage Seo
    Route::prefix('seo')->controller(\App\Http\Controllers\Admin\ManageSeoController::class)->group(function () {
        Route::get('/',  'index')->name('seo.index');
        Route::get('/create','create')->name('seo.create');
        Route::post('/store','store')->name('seo.store');
        Route::get('/edit/{seo}','edit')->name('seo.edit');
        Route::put('/update/{seo}','update')->name('seo.update');
        Route::delete('/delete/{seo}','destroy')->name('seo.destroy');
    });

    Route::prefix('tags')->controller(\App\Http\Controllers\Admin\ManageTagController::class)->group(function () {
        Route::get('/',  'index')->name('tags.index');
        Route::get('/create','create')->name('tags.create');
        Route::post('/store','store')->name('tags.store');
        Route::get('/edit/{tag}','edit')->name('tags.edit');
        Route::put('/update/{tag}','update')->name('tags.update');
        Route::delete('/delete/{tag}','destroy')->name('tags.destroy');
    });


    Route::prefix('pie-chart')->controller(\App\Http\Controllers\Admin\ManagePieChartUnitController::class)->group(function () {
        Route::get('/edit','edit')->name('pie-chart.edit');
        Route::put('/update','update')->name('pie-chart.update');
    });



});

