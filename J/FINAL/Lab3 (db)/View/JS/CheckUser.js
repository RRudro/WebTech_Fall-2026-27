function CheckUser()
{
    let username = document.getElementById("username").value;
    let reponse = document.getElementById("userresponse");
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(this.readyState==4 && this.status==200)
        {
            reponse.innerHTML = this.responseText;
        }
        else if (this.readyState ==4)
        {
            reponse.innerHTML = "Error" +this.responseText;
        }
            
    }
    xhttp.open("POST", "../../Controller/RegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlenconded");
    xhttp.send("checkUser=1&username="+encodeURIComponent(username));
}