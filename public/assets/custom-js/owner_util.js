function searchCountryStateCity(api, email, showAllCountry , routeName='') {
    $("#docuntry").select2();
    // $("#city").select2();
    $("#state").select2();


    function fetchAccessToken() {
        const apiUrl = "https://www.universal-tutorial.com/api/getaccesstoken";

        return axios.get(apiUrl, {
            headers: {
                Accept: "application/json",
                "X-Requested-With": "XMLHttpRequest",
                "api-token": api,
                "user-email": email,
            },
        });
    }

    function fetchCountries() {
        let getCoutnries = axios.get(routeName);
        console.log("SDd " , routeName)
        return getCoutnries;
    }

    function fetchState(accessToken, countryName = "") {
        console.log("State "  ,countryName) ;
        return axios.get(
            `https://www.universal-tutorial.com/api/states/${countryName}/`,
            {
                headers: {
                    Authorization: "Bearer " + accessToken,
                },
            }
        );
    }

    function fetchCity(accessToken, state = "") {
        return axios.get(
            `https://www.universal-tutorial.com/api/cities/${state}/`,
            {
                headers: {
                    Authorization: "Bearer " + accessToken,
                },
            }
        );
    }

    fetchAccessToken()
        .then(function (response) {
            var accessToken = response.data.auth_token;
            return fetchCountries(accessToken);
        })
        .then(function (response) {
            let countries = response.data;
            let selectedCoutryList = [];

            console.log("country " , countries.data)
            countries = countries.data ;

            $.each(countries, function (index, item) {
                if (showAllCountry == 0) {
                    if (
                        item.country_name === "United Kingdom" ||
                        item.country_name === "United States" ||
                        item.country_name === "Australia"
                    ) {
                        selectedCoutryList.push(item);
                    }
                } else {
                    selectedCoutryList.push(item);
                }
            });

            $.each(selectedCoutryList, function (index, item) {
                // console.log(item);
                $("#docuntry").append(
                    $("<option>", {
                        value: item.country_name,
                        text: item.country_name,
                        'data-id': item.id
                    })
                );
            });

            //! check the select refresh now
            $("#docuntry").select2();

            $(document).on("change", "#docuntry", (event) => {
                let getCountry = $(event.target).val();

                fetchAccessToken()
                    .then(function (response) {
                        var accessToken = response.data.auth_token;
                        return fetchState(accessToken, getCountry);
                        //console.log(fetchState(accessToken , getCountry));
                    })
                    .then(function (response) {
                        let states = response.data;
                        console.log(states);
                        $("#state").empty();
                        $("#state").append(
                            $("<option>", {
                                value: 0,
                                text: "Choose Region",
                            })
                        );

                        $.each(states, function (index, item) {
                            $("#state").append(
                                $("<option>", {
                                    value: item.state_name,
                                    text: item.state_name,
                                })
                            );
                        });
                        $("#state").select2();

                        //!============ now change state and pick the city
                        //!===============================================
                        //!===============================================
                        //!===============================================
                        // $(document).on("change", "#state", (event) => {
                        //     let getState = $(event.target).val();
                        //     fetchAccessToken()
                        //         .then(function (response) {
                        //             var accessToken = response.data.auth_token;
                        //             return fetchCity(accessToken, getState);
                        //         })
                        //         .then(function (response) {
                        //             let city = response.data;
                        //             console.log("city ", city);
                        //             $("#city").empty();
                        //             $("#city").append(
                        //                 $("<option>", {
                        //                     value: 0,
                        //                     text: "Choose City",
                        //                 })
                        //             );

                        //             $.each(city, function (index, item) {
                        //                 $("#city").append(
                        //                     $("<option>", {
                        //                         value: item.city_name,
                        //                         text: item.city_name,
                        //                     })
                        //                 );
                        //             });

                        //             $("#city").select2();
                        //         })
                        //         .catch(function (error) {
                        //             console.error("Error:", error);
                        //         });
                        // });
                    })
                    .catch(function (error) {
                        console.error("Error:", error);
                    });
                // var accessToken = response.data.auth_token;
            });
        })
        .catch(function (error) {
            console.error("Error:", error);
        });
}



//! search the selected country here
function searchSelectedCountryStateCity(api, email, showAllCountry, formData  , routeName='') {
    $("#docuntry").select2();

    function fetchAccessToken() {
        const apiUrl = "https://www.universal-tutorial.com/api/getaccesstoken";

        return axios.get(apiUrl, {
            headers: {
                Accept: "application/json",
                "X-Requested-With": "XMLHttpRequest",
                "api-token": api,
                "user-email": email,
            },
        });
    }

    // function fetchCountries(accessToken) {
    //     let getCoutnries = axios.get(
    //         "https://www.universal-tutorial.com/api/countries/",
    //         {
    //             headers: {
    //                 Authorization: "Bearer " + accessToken,
    //             },
    //         }
    //     );
    //     return getCoutnries;
    // }

    function fetchCountries(accessToken) {
        let getCoutnries = axios.get(routeName);
        return getCoutnries;
    }

    function fetchState(accessToken, countryName = "") {
        return axios.get(
            `https://www.universal-tutorial.com/api/states/${countryName}/`,
            {
                headers: {
                    Authorization: "Bearer " + accessToken,
                },
            }
        );
    }

    function fetchCity(accessToken, state = "") {
        return axios.get(
            `https://www.universal-tutorial.com/api/cities/${state}/`,
            {
                headers: {
                    Authorization: "Bearer " + accessToken,
                },
            }
        );
    }

    fetchAccessToken()
        .then(function (response) {
            var accessToken = response.data.auth_token;
            return fetchCountries(accessToken);
        })
        .then(function (response) {
            let countries = response.data;
            let selectedCoutryList = [];

            countries = countries.data ;

            $.each(countries, function (index, item) {
                if (showAllCountry == 0) {
                    if (
                        item.country_name === "United Kingdom" ||
                        item.country_name === "United States" ||
                        item.country_name === "Australia"
                    ) {
                        selectedCoutryList.push(item);
                    }
                } else {
                    selectedCoutryList.push(item);
                }
            });

            let sCountry = formData.docuntry;
            let sState = formData.state;
            let scity = formData.city;
            console.log("country name " , sCountry);

            $.each(selectedCoutryList, function (index, item) {
                $("#docuntry").append(
                    $("<option>", {
                        value: item.country_name,
                        text: item.country_name,
                        'data-id': item.id
                    })
                );
            });
            // Set the selected option based on the catId
            $("#docuntry").val(sCountry);

            //! check the select refresh now
            $("#docuntry").select2();

            //    console.log($("#docuntry").val());

            //! will automaticcally first assigned the save states value
            fetchAccessToken()
                .then(function (response) {
                    var accessToken = response.data.auth_token;
                    return fetchState(accessToken, sCountry);
                })
                .then(function (response) {
                    let states = response.data;
                    //console.log(states);
                    $("#state").empty();
                    $.each(states, function (index, item) {
                        $("#state").append(
                            $("<option>", {
                                value: item.state_name,
                                text: item.state_name,
                            })
                        );
                    });
                    // Set the selected option based on the catId
                    $("#state").val(sState);

                    //! check the select refresh now
                    $("#state").select2();
                });

            //! end of the  automaticcally first assigned the save states value

            //! start of the  automaticcally first assigned the save city value
            fetchAccessToken()
                .then(function (response) {
                    var accessToken = response.data.auth_token;
                    return fetchCity(accessToken, sState);
                })
                .then(function (response) {
                    let city = response.data;
                    //  console.log("city ", city);
                    //$("#city").empty();

                    $.each(city, function (index, item) {
                        $("#city").append(
                            $("<option>", {
                                value: item.city_name,
                                text: item.city_name,
                            })
                        );
                    });

                    // Set the selected option based on the catId
                    $("#city").val(scity);

                    $("#city").select2();
                });

            //! end of the  automaticcally first assigned the save city value
            $(document).on("change", "#docuntry", (event) => {
                let getCountry = $(event.target).val();

                fetchAccessToken()
                    .then(function (response) {
                        var accessToken = response.data.auth_token;
                        return fetchState(accessToken, getCountry);
                    })
                    .then(function (response) {
                        let states = response.data;
                        //console.log(states);

                        $("#state").empty();
                        $("#state").append(
                            $("<option>", {
                                value: 0,
                                text: "Choose Region",
                            })
                        );
                        $.each(states, function (index, item) {
                            $("#state").append(
                                $("<option>", {
                                    value: item.state_name,
                                    text: item.state_name,
                                })
                            );
                        });
                        $("#state").select2();

                        //!============ now change state and pick the city
                        //!===============================================
                        //!===============================================
                        //!===============================================
                    })

                    .catch(function (error) {
                        console.error("Error:", error);
                    });
                // var accessToken = response.data.auth_token;
            });
        })
        .catch(function (error) {
            console.error("Error:", error);
        });

    //! automatically assinged the states saved

    $(document).on("change", "#docuntry", (event) => {
        let getCountry = $(event.target).val();

        fetchAccessToken()
            .then(function (response) {
                var accessToken = response.data.auth_token;
                return fetchState(accessToken, getCountry);
            })
            .then(function (response) {
                let states = response.data;
                //console.log(states);

                $("#state").empty();
                $("#state").append(
                    $("<option>", {
                        value: 0,
                        text: "Choose Region",
                    })
                );
                $.each(states, function (index, item) {
                    $("#state").append(
                        $("<option>", {
                            value: item.state_name,
                            text: item.state_name,
                        })
                    );
                });
                $("#state").select2();
            })
            .catch(function (error) {
                console.error("Error:", error);
            });
        // var accessToken = response.data.auth_token;
    });
    //!============ now change state and pick the city
    //!===============================================
    //!===============================================
    //!===============================================
    $(document).on("change", "#state", (event) => {
        let getState = $(event.target).val();
        console.log("TEst ");

        fetchAccessToken()
            .then(function (response) {
                var accessToken = response.data.auth_token;
                return fetchCity(accessToken, getState);
            })
            .then(function (response) {
                let city = response.data;
                console.log("city ", city);
                $("#city").empty();
                $("#city").append(
                    $("<option>", {
                        value: 0,
                        text: "Choose City",
                    })
                );

                $.each(city, function (index, item) {
                    $("#city").append(
                        $("<option>", {
                            value: item.city_name,
                            text: item.city_name,
                        })
                    );
                });

                $("#city").select2();
            })
            .catch(function (error) {
                console.error("Error:", error);
            });
    });
}

//! make bar graph for the admin panel
