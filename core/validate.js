function validateTime(timeValue) {
    if (timeValue == null || timeValue == "" || timeValue == "undefined" || timeValue == "  :  ")
        return true;
    var d = timeValue.split(":");
    if (eval(d[0]) >= 24 || eval(d[0]) < 0) {
        return false;
    }
    if (eval(d[1]) >= 60 || eval(d[1]) < 0) {
        return false;
    }
}

function validateName(name) {
    if (name != "" && name != null) {
        return true
    } else {
        return false;
    }
}

function validateDate(strdate) {
    var date = strdate.split("/");
    if (eval(date[0]) > 31 || eval(date[1]) > 12) {
        return false;
    }
    return true;
}
function validateYear(strdate) {
    var date = strdate.split("/");
    // February has 29 days in any year evenly divisible by four,
    // EXCEPT for centurial years which are not also divisible by 400.
    year = date[2];
    return (((year % 4 == 0) && ((!(year % 100 == 0)) || (year % 400 == 0))) ? 29 : 28);
}

function validateDateRequired(strdate) {

    var date = strdate.split("/");

    if (eval(date[0]) > 31 || eval(date[1]) > 12 || strdate == "" || strdate == null) {
        return false;
    }
    return true;
}




function validateDropdown(strDropdown) {
    var dropdown = strDropdown;
    if (dropdown == "" || dropdown == null)
        return false;
    else
        return true;
}
//function number_format(amount, nDec, sDec, sTho){
//	if (!sDec) sDec = ',';
//	if (!sTho) sTho = '.';
//	amount = (amount * 1).toFixed(nDec);
//	if (isNaN(amount)) return NaN;
//	amountExp = (amount + '').split('.');
//	amount = amountExp[0];
//	var rgx = /(\d+)(\d{3})/;
//	while (rgx.test(amount)) {
//		amount = amount.replace(rgx,'$1' + sTho + '$2');
//	};
//	if (nDec > 0){
//		amount += sDec + amountExp[1];
//	};
//	return amount;
//};