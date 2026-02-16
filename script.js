// jquery code to generate age when dob is changed
$(document).ready(function (dob) {

  
  $("#datepicker").on("change", function (e) {
    let dob = $("#datepicker").val();
    let intermediate= dob.split("-")
    intermediate.reverse();
    intermediate= intermediate.toString();
    intermediate = intermediate.replaceAll(",","/");
    var today = new Date();
    dob = new Date(intermediate);
    var age = Math.floor((today - dob) / (365.25 * 24 * 60 * 60 * 1000));
    $("#age").val(age);
  });
});
// logic to validate phone number
function validating(elem) {
  document.getElementById("result").style.color = "red";
  if (isNaN(elem.value)) {
    document.getElementById("result").innerText = "must be numbers";
    document.getElementById("submit").disabled = true;
  } else {
    document.getElementById("result").innerText = "";
    document.getElementById("submit").disabled = false;
    if (elem.value.length > 10) {
      document.getElementById("result").innerText = "must be only 10 digits";
      document.getElementById("submit").disabled = true;
    }
  }
}
