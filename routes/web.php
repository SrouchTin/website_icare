<?php

use Illuminate\Support\Facades\Route;

// ---------------------- frontend ----------------------
    Route::match(['get','post'],'/icare benefites asia export-excel','ExportfacebookController@export');
   

    Route::get('language/{language}','LanguageController@index')->name('language.index');

        // Sign Up
    Route::match(['get','post'],'/icare benefites asia sign-up','WebhomeController@signup');
    Route::match(['get','post'],'/icare shop installment form','WebhomeController@submitIstallment');

        // jobSubmit
    Route::post('/job_form_submit/{job_id}','JobController@job_form_submit');
    Route::get('/jobSubmitDetails/{jobSubmitID}','WebhomeController@jobSubmitDetails');

        // en
    Route::redirect('/', '/home_en');
    Route::get('/home_en','WebhomeController@home_en');
    Route::get('/winner_detail_en/{winner_id}','WebhomeController@winner_detail_en');
    Route::get('/event_en','WebhomeController@event_en');
    Route::get('/event_detail_en/{winner_id}','WebhomeController@event_detail_en');
    Route::get('/career_en','WebhomeController@career_en');
    Route::get('/career-detail-en/{job_id}','WebhomeController@career_detail_en');
    Route::get('/customer_en','WebhomeController@customer_en');
    Route::get('/product_en','WebhomeController@product_en');
    Route::get('/shareholder_en','WebhomeController@shareholder_en'); 
    Route::get('/director_en','WebhomeController@director_en'); 
    Route::get('/cambodia_en','WebhomeController@cambodia_en');
    Route::get('/laos_en','WebhomeController@laos_en'); 
    Route::get('/leasing_en','WebhomeController@leasing_en'); 
    Route::get('/about_en','WebhomeController@about_en');
    Route::get('/management_en','WebhomeController@management_en');
    Route::get('/media','WebhomeController@media_en');
    Route::post('/apply_career','WebhomeController@apply_career');
    Route::get('/shop25_en','WebhomeController@shop25_en');

        // kh
    Route::get('/home_kh','WebhomeController@home_kh');
    Route::get('/allwinner_kh','WebhomeController@allwinner_kh');
    Route::get('/winner_detail_kh/{winner_id}','WebhomeController@winner_detail_kh');
    Route::get('/event_kh','WebhomeController@event_kh');
    Route::get('/event_details_kh/{event_id}','WebhomeController@event_details_kh');
    Route::get('/career_kh','WebhomeController@career_kh');
    Route::get('/career-detail-kh/{job_id}','WebhomeController@career_detail_kh');
    Route::get('/product_kh','WebhomeController@product_kh');
    Route::get('/customer_kh','WebhomeController@customer_kh');
    Route::get('/shareholder_kh','WebhomeController@shareholder_kh'); 
    Route::get('/director_kh','WebhomeController@director_kh'); 
    Route::get('/cambodia_kh','WebhomeController@cambodia_kh');
    Route::get('/laos_kh','WebhomeController@laos_kh'); 
    Route::get('/leasing_kh','WebhomeController@leasing_kh'); 
    Route::get('/about_kh','WebhomeController@about_kh');
    Route::get('/management_kh','WebhomeController@management_kh');
    Route::get('/media_kh','WebhomeController@media_kh');
    Route::get('/shop25_kh','WebhomeController@shop25_kh');
//----------------------  Backend new----------------------

    Route::get('/iCare Benefits Group login_admin','admin_controller@login_admin');
    Route::post('/admin_loged','admin_controller@admin_loged');
    Route::get('/admin_dashboard','admin_logout_controller@admin_dashboard');
    Route::get('/admin_logout','admin_logout_controller@admin_logout');

    Route::get('/register_admin','register_controller@register_admin');
    Route::post('/save_register','register_controller@save_register');

                // facebook signup
    Route::get('/icare benefits asia allsignup','FacebooksignupController@signup');
                
                // logo
    Route::get('/add_logo','logo_controller@add_logo');
    Route::post('/save_logo','logo_controller@save_logo');
    Route::get('/all_logo','logo_controller@all_logo');
    Route::get('/active_logo/{logo_id}','logo_controller@active_logo');
    Route::get('/un_active_logo/{logo_id}','logo_controller@un_active_logo');
    Route::get('/edit_logo/{logo_id}','logo_controller@edit_logo');
    Route::post('/update_logo/{logo_id}','logo_controller@update_logo');
    Route::get('/delete_logo/{logo_id}','logo_controller@delete_logo');
                 // BOD
    Route::get('/add_bod','bod_controller@add_bod');
    Route::get('/all_bod','bod_controller@all_bod');
    Route::post('/save_bod','bod_controller@save_bod');
    Route::get('/active_bod/{bod_id}','bod_controller@active_bod');
    Route::get('/un_active_bod/{bod_id}','bod_controller@un_active_bod');
    Route::get('/edit_bod/{bod_id}','bod_controller@edit_bod');
    Route::post('/update_bod/{bod_id}','bod_controller@update_bod');
    Route::get('/delete_bod/{bod_id}','bod_controller@delete_bod');
                // job
    Route::get('/add_job','job_controller@add_job');
    Route::post('/save_job','job_controller@save_job');
    Route::post('/update_job/{job_id}','job_controller@update_job');
    Route::get('/all_job','job_controller@all_job');
    Route::get('/active_job/{job_id}','job_controller@active_job');
    Route::get('/un_active_job/{job_id}','job_controller@un_active_job');
    Route::get('/edit_job/{job_id}','job_controller@edit_job');
    Route::get('/delete_job/{job_id}','job_controller@delete_job');
    Route::get('/apply_job','job_controller@apply_job');

                // partner
    Route::get('/all_partner','partner_controller@all_partner');
    Route::get('/add_partner','partner_controller@add_partner');
    Route::post('/save_partner','partner_controller@save_partner');
    Route::post('/update_partner/{partner_id}','partner_controller@update_partner');
    Route::get('/active_partner/{partner_id}','partner_controller@active_partner');
    Route::get('/un_active_partner/{partner_id}','partner_controller@un_active_partner');
    Route::get('/edit_partner/{partner_id}','partner_controller@edit_partner');
    Route::get('/delete_partner/{partner_id}','partner_controller@delete_partner');
                // event
    Route::get('/add_event','event_controller@add_event');
    Route::get('/all_event','event_controller@all_event');
    Route::post('/save_event','event_controller@save_event');
    Route::post('/update_event/{event_id}','event_controller@update_event');
    Route::get('/active_event/{event_id}','event_controller@active_event');
    Route::get('/un_active_event/{event_id}','event_controller@un_active_event');
    Route::get('/edit_event/{event_id}','event_controller@edit_event');
    Route::get('/delete_event/{event_id}','event_controller@delete_event');
                // winner
    Route::get('/add_winner','winners_controller@add_winner');
    Route::post('/save_winner','winners_controller@save_winner');
    Route::post('/update_winner/{winner_id}','winners_controller@update_winner');
    Route::get('/all_winner','winners_controller@all_winner');
    Route::get('/edit_winner/{winner_id}','winners_controller@edit_winner');
    Route::get('/delete_winner/{winner_id}','winners_controller@delete_winner');
             // job submit
    Route::get('/job_submit','job_submit_controller@job_submit');
    
            // For Content
    Route::get('/all_form_about','content_controller@all_form_about');
    Route::get('/add_form_about','content_controller@add_form_about');
    Route::post('/save_form_about','content_controller@save_form_about');
    Route::get('/edit_form_about/{about_id}','content_controller@edit_form_about');
    Route::post('/update_form_about/{about_id}','content_controller@update_form_about');
    Route::post('/delete_form_about/{about_id}','content_controller@delete_form_about');

    Route::get('/all_form_product','content_controller@all_form_product');
    Route::get('/add_form_product','content_controller@add_form_product');
    Route::post('/save_form_product','content_controller@save_form_product');
    Route::get('/edit_form_product/{product_id}','content_controller@edit_form_product');
    Route::post('/update_form_product/{product_id}','content_controller@update_form_product');
    Route::post('/delete_form_product/{product_id}','content_controller@delete_form_product');

    Route::get('/all_form_event','content_controller@all_form_event');
    Route::get('/add_form_event','content_controller@add_form_event');
    Route::post('/save_form_event','content_controller@save_form_event');
    Route::get('/edit_form_event/{event_id}','content_controller@edit_form_event');
    Route::post('/update_form_event/{event_id}','content_controller@update_form_event');
    Route::post('/delete_form_event/{event_id}','content_controller@delete_form_event');
    
    