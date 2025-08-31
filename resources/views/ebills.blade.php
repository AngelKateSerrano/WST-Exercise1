<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Electric Bills</title>
</head>

<body>
        <div id="result" style="width: 400px; height:200px; border:2px solid black; border-radius:5px; font-size: 50px; text-align:center; text-indent: 10px; margin-top:10px">
            Electric Bills

           <div style="text-align: justify; font-size:11px;">
                <h2 id="greet"></h2>
                <h2 id="tc"></h2>
                <h2 id="tb"></h2>
                <h2 id="ctype"></h2>
           </div>
        
        </div>


    <script>
    const customerfname = "{{ $fullname }}";   
    const customertype = "{{ $custype }}";     
    const consumption = {{ $consumption }};    
    const totalbills = {{ $totalbill}};        

    
    let alertmessage = `Good day, ${customerfname}!\n\nYour total consumption is: ${consumption} kWh.\n\nYour total bill is: ₱${totalbills} \n\nCustomer Type: ${customertype}`;

   

     document.getElementById("greet").innerText = `Good day, ${customerfname}!`;
        document.getElementById("tc").innerText = `Your total consumption is: ${consumption} kWh`;
        document.getElementById("tb").innerText = `Your total bills is: ₱${totalbills}`;

        if (customertype === 'lifeline') {
            document.getElementById("ctype").innerText = "Customer Type: Low Income Household";
        } else if (customertype === 'regular') {
            document.getElementById("ctype").innerText = "Customer Type: Regular Household";
        } else if (customertype === 'commercial') {
            document.getElementById("ctype").innerText = "Customer Type: Commercial";
        }
        alert(alertmessage);




    </script>
</body>
</html>
