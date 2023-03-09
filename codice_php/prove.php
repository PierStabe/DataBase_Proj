<?/*php
session_start();
//echo $_SESSION['righe'];
echo $_SESSION['punteggio'];*/
?>



<html>

    <head>

        <script>
            function text(x){
                if(x == 0) document.getElementById('mycode').style.display="block";
                else document.getElementById("mycode").style.display="none";
                return;
            }
        </script>
    </head>


    <body>
        
    <div>

        <label class="label" name="fir">FIR</label>
        <div>
            <label class="radio-container" >YES
                <input type="radio" name="fir" value="YES" onclick="text(0)">
                <span class="checkmark"></span>
            </label>

            <label class="radio-container" >NO
                <input type="radio" name="fir" value="NO" onclick="text(1)">
                <span class="checkmark"></span>
            </label>
        </div>


    </div>

    <div id="mycode">

        <label class="label">fir number</label>
        <input type="text" name="fno" id="fno" placeholder="enter">
        <span></span>
    </div>



    </body>

</html>