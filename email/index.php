<!DOCTYPE html>
<html>
<head>
    <title>HR Email Response Tool</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f2f2f2;
            padding:20px;
        }
        .container{
            width:450px;
            margin:auto;
            background:#fff;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px #ccc;
        }
        input, select, textarea{
            width:100%;
            padding:10px;
            margin:10px 0;
            border:1px solid #ddd;
            border-radius:5px;
        }
        button{
            background:#007bff;
            color:#fff;
            padding:12px;
            border:none;
            width:100%;
            cursor:pointer;
            border-radius:5px;
            margin-top:15px;
        }
        button:hover{
            background:#0056b3;
        }
        .radio-group{
            display:flex;
            justify-content:space-between;
            margin-top:10px;
        }
    </style>

    <script>
        function previewEmail() {
            let name = document.getElementById('name').value;
            let position = document.getElementById('position').value;
            let status = document.querySelector('input[name="status"]:checked');
            
            if (!name || !position || !status) {
                alert("Please fill all fields.");
                return;
            }

            let emailTemplate = "";
            if (status.value === "Selected") {
                emailTemplate = `Dear ${name},\n\nWe are pleased to inform you that you have been selected for the position of ${position}.\n\nBest regards,\nHR Team`;
            } else {
                emailTemplate = `Dear ${name},\n\nThank you for applying for the position of ${position}.\n\nWe regret to inform you that we will proceed with other candidates.\n\nBest regards,\nHR Team`;
            }

            document.getElementById("previewBox").value = emailTemplate;
        }
    </script>

</head>
<body>

<div class="container">
    <h2>HR Email Response Tool</h2>

    <form action="send_email.php" method="POST">

        <label>Candidate Name</label>
        <input type="text" name="name" id="name" required>

        <label>Candidate Email</label>
        <input type="email" name="email" id="email" required>

        <label>Position Applied For</label>
        <input type="text" name="position" id="position" required>

        <label>Status</label>
        <div class="radio-group">
            <label><input type="radio" name="status" value="Selected"> Selected</label>
            <label><input type="radio" name="status" value="Rejected"> Rejected</label>
        </div>

        <textarea id="previewBox" rows="8" placeholder="Preview will appear here..."></textarea>

        <button type="button" onclick="previewEmail()">Preview Email</button>
        <button type="submit">Send Email</button>

    </form>
</div>

</body>
</html>
