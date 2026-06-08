$(document).ready(function () { 
    $('#live-search').on('keyup', function (){
        let fraza = $(this).val().trim();
        let idKategorii = new URLSearchParams(window.location.search).get('id_kategorii') || '';

        if(fraza.length === 0){
            $('#search-results').hide().empty();
            return;
        }

        $.ajax({
            url: 'szukaj.php',
            method: 'GET',
            data: {
                fraza: fraza,
                id_kategorii: idKategorii
            },
            success: function (data){
                $('#search-results').html(data).show();
            },
            error: function (){
                console.error('Błąd podczas wyszukiwania w locie.');
            }
        });
    });

    $(document).on('click', function (e) {  
        if(!$(e.target).closest('.search-box').length){
            $('#search-results').hide();
        }
    });

    $('#btn-fav-toggle').on('click', function() {
        var button = $(this);
        var autoId = button.data('id');            

        $.ajax({
            url: 'toggle_favourites.php',
            method: 'POST',
            data: { samochod_id: autoId },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'added') {
                    button.html('&#9829;'); 
                    button.addClass('active');
                } else if (response.status === 'removed') {
                    button.html('&#9825;'); 
                    button.removeClass('active');
                } else if (response.status === 'error') {
                    alert(response.message);
                }
            },
            error: function() {
                alert('Wystąpił błąd komunikacji asynchronicznej.');
            }
        });
    });    
    
    $('.btn-fav-toggle').on('click', function() {
        var button = $(this);
        var autoId = button.data('id'); 
        var cardElement = button.closest('.movie-card');           

        $.ajax({
            url: 'toggle_favourites.php',
            method: 'POST',
            data: { samochod_id: autoId },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'added') {
                    button.html('&#9829;'); 
                    button.addClass('active');
                } else if (response.status === 'removed') {
                    button.html('&#9825;'); 
                    button.removeClass('active');

                    if(window.location.pathname.includes('ulubione.php')){
                        cardElement.fadeOut(400, function(){
                            $(this).remove();

                            if($('.movie-card').length === 0){
                                $('.movies-grid').html('<p class="no-results">Brak samochodów spełniających kryteria</p>');
                            }
                        });
                    }
                } else if (response.status === 'error') {
                    alert(response.message);
                }
            },
            error: function() {
                alert('Wystąpił błąd komunikacji asynchronicznej.');
            }
        });
    }); 


    $('.btn-toggle-details').on('click', function(){
        var extraDetails = $(this).next('.user-extra-details');

        extraDetails.slideToggle(200);

        if($(this).text().trim() === 'Więcej'){
            $(this).text('Mniej');
        }else{
            $(this).text('Więcej');
        }
    });

    $('.btn-ajax-delete-admin').on('click', function(e) {
        e.preventDefault(); 
        
        var carId = $(this).data('id'); 
        var rowElement = $('#auto-row-' + carId); 
        var reservationRows = $('.rezerwacja-row-car-' + carId);

        if (confirm('Czy na pewno chcesz usunąć ten samochód?')) {
            
            rowElement.fadeOut(400, function () {  
                $(this).remove();
            });

            reservationRows.fadeOut(400, function(){
                $(this).remove();
            })

            $.ajax({
                url: 'delete_car.php',
                type: 'POST',
                data: { id: carId },
                dataType: 'json',
            });
        }
    });
        
    $('.btn-ajax-delete').on('click', function(e) {
        e.preventDefault();
        var carId = $(this).data('id');
        var cardElement = $(this).closest('.car-card');

        if (confirm('Czy na pewno chcesz trwale usunąć ten samochód z floty?')) {
            cardElement.fadeOut(400, function() {
                $(this).remove();
            });

            $.ajax({
                url: window.location.pathname.substring(0, window.location.pathname.lastIndexOf('/')) + '/delete_car.php',
                type: 'POST',
                data: { id: carId },
                dataType: 'json'
            });
        }
    });

    $('.btn-ajax-delete-review').on('click', function(e) {
        e.preventDefault();
        
        var reviewId = $(this).data('id'); 
        var reviewCard = $('#review-card-' + reviewId); 

        if (confirm('Czy na pewno chcesz usunąć tę opinię?')) {

            reviewCard.fadeOut(400, function() {
                $(this).remove();

                var countElement = $('.reviews-section h3');
                if (countElement.length) {
                    var currentCount = parseInt(countElement.text().replace(/[^0-9]/g, '')) || 0;
                    if (currentCount > 0) {
                        countElement.text('Opinie użytkowników (' + (currentCount - 1) + ')');
                    }
                }
            });

            $.ajax({
                url: window.location.pathname.substring(0, window.location.pathname.lastIndexOf('/')) + '/delete_opinion.php',
                type: 'POST',
                data: { id: reviewId },
                dataType: 'json'
            });
        }
    });

    $('.btn-ajax-delete-user').on('click', function(e) {
        e.preventDefault();
        var userId = $(this).data('id');
        var userItem = $(this).closest('.user-item');

        if (confirm('Czy na pewno chcesz usunąć tego użytkownika?')) {
            $.ajax({
                url: 'usun_uzytkownika.php',
                type: 'POST',
                data: { id: userId },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        userItem.fadeOut(400, function() { $(this).remove(); });
                    } else {
                        alert(response.message);
                    }
                }
            });
        }
    });
});