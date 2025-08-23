<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Electric Bills</title>
</head>

<body>
    <div id="app" >hello</div>

    <script>
    const customerfname = "{{ $fullname }}";   // string
    const customertype = "{{ $custype }}";     // string
    const consumption = {{ $consumption }};    // number
    const totalbill = {{ $totalbill }};        // number

    // ✅ Corrected template literals
    let alertmessage = `Good day, ${customerfname}!\n\nYour total consumption is: ${consumption} kWh.\n\nYour total bill is: ₱${totalbill}`;

    if (customertype === 'Lifeline') {
        alertmessage += '\n\nCustomer Type: Low Income Household';
    } else if (customertype === 'Regular') {
        alertmessage += '\n\nCustomer Type: Regular Household';
    } else if (customertype === 'Commercial') {
        alertmessage += '\n\nCustomer Type: Commercial';
    }

    alert(alertmessage);
    </script>
</body>
</html>
