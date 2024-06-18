console.log("SDs dssf")
    const fetchCustomCountryList = (input) =>{
        $.ajax({
            url: "fetch-countries-list",
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                // console.log(response)
                let catResdata = response.data ;
          

                let selector = $(input) ;


                $.each(catResdata, function (index, item) {
                    selector.append(
                            $("<option>", {
                                value: item.short_name ,
                                text:  item.country_name.toUpperCase() ,
                            })
                        );
                    });

                    // Set the selected option based on the catId
                    selector.select2() ;
            }
        
        })

    }
    // fetchCountryListHere() ;


// })