<!DOCTYPE html>
<html lang="en">
<head>
    <title>Confirmation</title>
    @vite('resources/css/app.css')
</head>
<body>
    <div style="background-color:white; color: black; font-size: 16px; font-family:'Times New Roman', Times, serif; ">
        <p>
            <img src="{{ $message->embed(public_path('assets/icons/DPS_new.png')) }}" alt="Deerwalk Pokhara School" style="width:220px; height:auto;">
        </p>
        <p>Greetings from Deerwalk Pokhara School,</p>
        <p>
            Thank you for submitting your application! Our admissions team will reach out to you soon to guide you through the next steps.<br/>
            <br/>For immediate assistance, please contact us at:<br/>
            Tej Kafle<br/>
            <a href="tel:+977061589171" style="color:blue; text-decoration:underline;">+977-061-589171</a>, 
            <a href="tel:+9779841085205" style="color:blue; text-decoration:underline;">+977-9841085205</a><br/>
            Admin Manager | Admin Department
        </p>
        <p>Best regards,<br>Deerwalk Pokhara School</p>
        <p>--</p>
        <p>Deerwalk Pokhara School, Pokhara-10, Ramghat, Kaski, Nepal. <br>
        <span style="color:#21AA8C">Contact:</span> 061589171, 061586045 <br>
        <a href="https://deerwalk.edu.np/pokhara-school">deerwalk.edu.np/pokhara-school</a></p>
    </div>
</body>
</html>
