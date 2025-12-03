// ---------------------- backend -----------------------

        // *** admin login ***
    Route::get('/login','AdminController@login');
        // run function admin to login
    Route::post('/admin','AdminController@admin');
        // after run function admin it will be run this route to show dashboard
    Route::get('/dashboard','LogoutController@dashboard');
        // this for log out
    Route::get('/logout','LogoutController@logout');

        // route related controller when click btn link
    Route::get('/addpartner','PartnerController@addpartner');
    Route::get('/addevent','EventController@addevent');
    Route::get('/addjob','JobController@addjob');
    Route::get('/addwinner','winner_controller@addwinner');
    Route::post('/savewinner','winner_controller@savewinner');
    // Route::post('/saveJob','JobController@saveJob');
    Route::post('/savePartner','PartnerController@savePartner');
    Route::post('/saveEvent','EventController@saveEvent');

    Route::get('/allpartner','PartnerController@allpartner');
    Route::get('/allevent','EventController@allevent');
    Route::get('/alljob_request','job_request_controller@alljob_request');
    Route::get('/allwinner','winner_controller@allwinner');

    Route::get('/unActiveJob/{jobID}','JobController@unActiveJob');
    Route::get('/unActiveEvent/{eventID}','EventController@unActiveEvent');
    Route::get('/unActivatePartner/{partnerID}','PartnerController@unActivatePartner');

    Route::get('/ActiveJob/{jobID}','JobController@ActiveJob');
    Route::get('/ActiveEvent/{eventID}','EventController@ActiveEvent');
    Route::get('/ActivatePartner/{partnerID}','PartnerController@ActivatePartner');

    Route::get('/editJob/{jobID}','JobController@editJob');
    Route::get('/editEvent/{eventID}','EventController@editEvent');
    Route::get('/editPartner/{partnerID}','PartnerController@editPartner');
    Route::get('/editwinner/{winner_id}','winner_controller@editwinner');

    Route::post('/updateJob/{jobID}','JobController@updateJob');
    Route::post('/updateEvent/{eventID}','EventController@updateEvent');
    Route::post('/updatePartner/{partnerID}','PartnerController@updatePartner');
    Route::post('/updateWinner/{winnerID}','winner_controller@updateWinner');

    Route::get('/deleteJob/{jobID}','JobController@deleteJob');
    Route::get('/deleteEvent/{eventID}','EventController@deleteEvent');
    Route::get('/deletePartner/{partnerID}','PartnerController@deletePartner');
    Route::get('/deletewinner/{winner_id}','winner_controller@deletewinner');