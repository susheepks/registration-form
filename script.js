$(document).ready(function () {

    $("#regForm").on("submit", function (e) {
        e.preventDefault();

        // Get values
        $("#r-name").text($("#name").val());
        $("#r-email").text($("#email").val());
        $("#r-phone").text($("#phone").val());
        $("#r-gender").text($("input[name='gender']:checked").val());
        $("#r-course").text($("#course").val());
        $("#r-address").text($("#address").val());

        // Switch screens
        $("#formSection").hide();
        $("#resultSection").show();

        alert("Form Submitted Successfully!");
    });

    $("#backBtn").click(function () {
        $("#resultSection").hide();
        $("#formSection").show();
    });

});
