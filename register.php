<html>
    <head>
        <title> Visitor Registration </title>
        <style>
            body {
                font-family: Arial, sans-serif;
            }

            .required{
                color: red;
                font-weight: bold;
            }

            input, select {
                padding: 6px;
                margin-top: 4px;
            }  
            
            
        </style>
        <script>
            function checkcity(value){
                if(value ==="other"){
                   document.getElementById("otherCityDiv").style.display="block";
                }
                else {
                    document.getElementById("otherCityDiv").style.display="none";
                }
            }
        </script>
    </head>

<body>
    <h2>Visitor Registration</h2>
<p><span class="required">*</span>indicates required fields</p>

<form method="post" action="insert_visitor.php">
 
  <!--Full Name-->
  <label>
    Full Name <span class="required">*</span><br>
    <input type="text" name="name" required pattern="^[A-Za-z ]+$" title="name should contain only letters">
  </label>
  <BR><BR>

  <!--Mobile-->
<label>
    Mobile<span class="required">*</span><br>
    <input type="text" name="mobile" required pattern="[0-9]{10}" title="mobile number must be exactly 10 digits">
</label>
<br><br>

 <!--Gender-->
    Gender<span class="required">*</span><br>
    <input type="radio" name="gender" value="male" required>male
     <input type="radio" name="gender" value="female" required>female
     <input type="radio" name="gender" value="other" required>other
    <br><br>
   
    <!--DOB-->
    <lable>
        Date of Birth<span class="required">*</span> <br>
        <input type="date" name="dob" required>
 </lable>
 <br><br>
  <!--City-->
  <label>
    City<span class="required">*</span><br>
    <select name="city"
    onchange="checkcity(this.value)"required>
    <option value="">Select City</option>
     <option value="Ahmedabad">Ahmedabad</option>
      <option value="Surat">Surat</option>
       <option value="Vadodara">Vadodara</option>
        <option value="Rajkot">Rajkot</option>
         <option value="other">Other</option>
  </select>
</label>
<br><br>

 <!--Other City-->
 <div id="otherCityDiv" style="display:none;">
<label>
    Enter City<span class="required">*</span><br>

    <input type="text" name="other_city">
</label>
<br><br>
</div>

<button type="submit">Register</button>
</form>
</body>
</html>