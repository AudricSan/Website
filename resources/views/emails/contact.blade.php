<!DOCTYPE html>
<html>
    <body style="margin: 0; padding: 24px; background-color: #131009; color: #f3efe8; font-family: 'Quicksand', sans-serif;">
        <h1 style="margin: 0 0 16px; font-size: 20px;">Nouvelle demande de contact</h1>
        <p style="margin: 0 0 8px;"><strong>Nom :</strong> {{ $name }}</p>
        <p style="margin: 0 0 8px;"><strong>Email :</strong> {{ $email }}</p>
        <p style="margin: 0 0 16px;"><strong>Sujet :</strong> {{ $subject }}</p>
        <p style="margin: 0; white-space: pre-line;">{{ $message }}</p>
    </body>
</html>
