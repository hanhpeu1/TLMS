$(document).ready(function () {

    //When page loads...
    $(".tab_content").hide(); //Hide all content
    $("ul.tabs li:first").addClass("active").show(); //Activate first tab
    $(".tab_content:first").show(); //Show first tab content

    //On Click Event
    $("ul.tabs li").click(function () {

        $("ul.tabs li").removeClass("active"); //Remove any "active" class
        $(this).addClass("active"); //Add "active" class to selected tab
        $(".tab_content").hide(); //Hide all tab content

        var activeTab = $(this).find("a").attr("href"); //Find the href attribute value to identify the active tab + content
        $(activeTab).fadeIn(); //Fade in the active ID content
        return false;
    });

    $(".school_content").hide(); //Hide all content
    $("ul.schools li:first").addClass("active").show(); //Activate first tab
    $(".school_content:first").show(); //Show first tab content

    //On Click Event
    $("ul.schools li").click(function () {

        $("ul.schools li").removeClass("active"); //Remove any "active" class
        $(this).addClass("active"); //Add "active" class to selected tab
        $(".school_content").hide(); //Hide all tab content

        var schoolActiveTab = $(this).find("a").attr("href"); //Find the href attribute value to identify the active tab + content
        $(schoolActiveTab).fadeIn(); //Fade in the active ID content
        return false;
    });


    var untilYear = new Date();
    var sinceYear = new Date('08/25/2011');
    $('#defaultCountdown').countdown({since: sinceYear, until: untilYear});



});
function check() {
    var form = document.regform;
    if (form.school.value == "")
    {
        alert("Mời bạn nhập tên trường!");
        form.school.focus();
        return false;
    }
    if (form.phone.value == "")
    {
        alert("Mời bạn nhập số điện thoại!");
        form.phone.focus();
        return false;
    }
    if (form.checkCaptcha.value != form.verify.value) {
        alert('Bạn nhập sai hoặc chưa nhập mã xác nhận, mời bạn nhập lại!');
        form.verify.focus();
        return false;
    }

    if (form.content.value == "")
    {
        alert("Mời bạn nhập thông tin ưu đãi!");
        form.content.focus();
        return false;
    }

    return true;
}