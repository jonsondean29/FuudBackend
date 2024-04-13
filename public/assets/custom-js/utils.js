$(document).ready(() => {
    //! profile image validator
    const verifyUploadedImage = (input) => {
        // const fileInput = document.getElementById("cust_profile_pic");
        const fileInput = document.getElementById(input);

        if (fileInput != "") {
            var filePath = fileInput.value;
            var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;
            if (!allowedExtensions.exec(filePath)) {
                alert("Please select an image file (jpg, jpeg, png, or gif)");
                return false;
            }
            return true;
        }
    };
});

// let timeSlots = [
//     {day: 'Sunday', time: '10:00 AM - 12:00 PM'},
//     {day: 'Monday', time: '12:00 PM - 02:00 PM'},
//     {day: 'Tuesday', time: '02:00 PM - 04:00 PM'},
//     {day: 'Wednesday', time: '04:00 PM - 06:00 PM'},
//     {day: 'Thursday', time: '10:00 AM - 12:00 PM'},
//     {day: 'Friday', time: '12:00 PM - 02:00 PM'},
//     {day: 'Saturday', time: '02:00 PM - 04:00 PM'}
// ];
