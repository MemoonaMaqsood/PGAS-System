
    function valid()
        {
            var pattern=/^[A-Za-z\s]+$/;
            // var idcard=/^[0-9+]{5}-[0-9+]{7}-[0-9]{1}&/;
            var name=document.getElementById('name').value;
            // var cnic=document.getElementById('cnic').value;
            if (name=='') {
            document.getElementById('msg').innerHTML="<font color='red'>Fill please this..</font>";
            return false;
            }
            if (name.length<3) {
            document.getElementById('msg').innerHTML="<font color='red'>Chracters must be Min 3..</font>";
            return false;
            }
            if (name.length>20) {
            document.getElementById('msg').innerHTML="<font color='red'>Chracters must be Max 30..</font>";
            return false;
            }
             
            if (name=='abc') {
            document.getElementById('msg').innerHTML="<font color='red'>Please enter a proper name</font>";
            return false;
            }

            if (name=='xyz') {
            document.getElementById('msg').innerHTML="<font color='red'>Please enter a proper name</font>";
            return false;
            }


            if (name.match(pattern))
            true;
            else{
            document.getElementById('msg').innerHTML="<font color='red'>Only Characters</font>";
            return false;
            }
      


      // for city feild validation

            var cpattern=/^[A-Za-z\s]+$/;
            var city=document.getElementById('city').value;

            if (city=='') {
            document.getElementById('cmsg').innerHTML="<font color='red'>Fill please this..</font>";
            return false;
            }
            if (city.length<3) {
            document.getElementById('cmsg').innerHTML="<font color='red'>Chracters must be Min 3..</font>";
            return false;
            }
            if (city.length>20) {
            document.getElementById('cmsg').innerHTML="<font color='red'>Chracters must be Max 30..</font>";
            return false;
            }
             
            if (city=='abc') {
            document.getElementById('cmsg').innerHTML="<font color='red'>Please enter a proper name</font>";
            return false;
            }

            if (city=='xyz') {
            document.getElementById('cmsg').innerHTML="<font color='red'>Please enter a proper name</font>";
            return false;
            }


            if (city.match(cpattern))
            true;
            else{
            document.getElementById('cmsg').innerHTML="<font color='red'>Only Characters</font>";
            return false;
            }

      // For State feild validations

            var spattern=/^[A-Za-z\s]+$/;
            var state=document.getElementById('state').value;

            if (state=='') {
            document.getElementById('smsg').innerHTML="<font color='red'>Fill please this..</font>";
            return false;
            }
            if (state.length<3) {
            document.getElementById('smsg').innerHTML="<font color='red'>Chracters must be Min 3..</font>";
            return false;
            }
            if (state.length>20) {
            document.getElementById('smsg').innerHTML="<font color='red'>Chracters must be Max 30..</font>";
            return false;
            }
             
            if (state=='abc') {
            document.getElementById('smsg').innerHTML="<font color='red'>Please enter a proper name</font>";
            return false;
            }

            if (state=='xyz') {
            document.getElementById('smsg').innerHTML="<font color='red'>Please enter a proper name</font>";
            return false;
            }


            if (state.match(spattern))
            true;
            else{
            document.getElementById('smsg').innerHTML="<font color='red'>Only Characters</font>";
            return false;
            }


      }

