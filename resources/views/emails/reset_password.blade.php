<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Réinitialisation mot de passe</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:'Inter',Arial,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" style="padding:40px 20px;">
    <tr>
      <td align="center">
        <table width="560" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.08);">
          
          <!-- Header -->
          <tr>
            <td style="background:#1e1b4b;padding:32px 40px;text-align:center;">
              <table cellpadding="0" cellspacing="0" style="margin:0 auto;">
                <tr>
                  <td style="background:#4f46e5;border-radius:10px;width:44px;height:44px;text-align:center;vertical-align:middle;">
                    <span style="color:#fff;font-weight:700;font-size:16px;">OR</span>
                  </td>
                  <td style="padding-left:12px;">
                    <div style="color:#fff;font-size:18px;font-weight:700;">ORMVATF</div>
                    <div style="color:rgba(255,255,255,.4);font-size:11px;">Gestion du Courrier</div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding:40px;">
              <h1 style="margin:0 0 8px;font-size:22px;font-weight:700;color:#1e293b;">Réinitialisation du mot de passe</h1>
              <p style="margin:0 0 28px;font-size:14px;color:#64748b;line-height:1.6;">Vous avez demandé la réinitialisation de votre mot de passe. Utilisez le code ci-dessous :</p>

              <!-- Code Box -->
              <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:28px;">
                <tr>
                  <td align="center" style="background:#f1f5f9;border:2px dashed #e2e8f0;border-radius:12px;padding:28px;">
                    <div style="font-size:11px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:#64748b;margin-bottom:12px;">Code de vérification</div>
                    <div style="font-size:36px;font-weight:700;letter-spacing:12px;color:#4f46e5;font-family:monospace;">{{ $code }}</div>
                    <div style="font-size:12px;color:#94a3b8;margin-top:12px;">⏱ Expire dans 15 minutes</div>
                  </td>
                </tr>
              </table>

              <p style="margin:0 0 8px;font-size:13px;color:#64748b;line-height:1.6;">Entrez ce code sur la page de réinitialisation pour créer un nouveau mot de passe.</p>
              <p style="margin:0;font-size:13px;color:#94a3b8;line-height:1.6;">Si vous n'avez pas demandé cette réinitialisation, ignorez ce message.</p>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background:#f8fafc;padding:20px 40px;border-top:1px solid #e2e8f0;text-align:center;">
              <p style="margin:0;font-size:12px;color:#94a3b8;">© {{ date('Y') }} ORMVATF — Gestion du Courrier</p>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>
