function validateForm(){

    // create a shortcut to the form
    let form = document.frmLogin;

    // create a shortcut to the first name text box
    let firstName = form.txtFirstName.value.trim(); // remove the leading and trailing spaces


// shortcut to the message div
let message = document.getElementById("divMessage");

    // check to see if the name is empty and display error message if empty 
    if (firstName.length == 0){
    message.textContent = "Put Your Name in and Find Out!";
    return false;

    }
    
    return true;


}