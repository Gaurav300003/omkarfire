OMKAR FIRE & SAFETY SOLUTION — WEBSITE PACKAGE

PACKAGE CONTENTS
- index.php: working PHP website (recommended for InfinityFree testing)
- assets/: CSS, JavaScript, images extracted from the supplied company profile and one generated industrial hero visual
- assets/omkar-fire-license.pdf: supplied Maharashtra Form N licence
- storage/: contact enquiry CSV storage (protected from public web access)
- laravel-source/: Laravel starter source files (requires Composer and a compatible PHP host)

TEST LOCALLY (EASIEST)
1. Install XAMPP (Windows) or MAMP (Mac).
2. Copy the complete omkar_site folder into htdocs (XAMPP) or the web root.
3. Start Apache.
4. Open http://localhost/omkar_site/ . PHP is required; opening index.php as a file will not run it.
5. Submit the contact form. Check storage/enquiries.csv on the server to verify that the enquiry was recorded.

TEST ON INFINITYFREE (PHP EDITION)
1. Create a free account at https://www.infinityfree.com/ and create a hosting account/subdomain.
2. Open the hosting Control Panel → Online File Manager (or connect using the FTP details shown in the panel).
3. Open the account's htdocs directory.
4. Upload the CONTENTS of this package's omkar_site folder directly into htdocs. Do not upload the outer folder as an extra nesting level.
5. Ensure index.php is directly inside htdocs, and assets/ is alongside it.
6. Visit your assigned subdomain over HTTPS and test navigation, mobile layout, PDF licence link and contact form.
7. If the contact form cannot write enquiries.csv, check that /storage is writable by PHP (typically folder permission 755; host policy may vary). The form stores enquiries in a protected CSV file; it does not send email. InfinityFree free hosting does not support PHP mail(); configure an external SMTP provider or a mail API before production if email notifications are required.

IMPORTANT HOSTING / LARAVEL NOTE
InfinityFree is suitable for trying the plain PHP edition in this ZIP. InfinityFree currently advertises PHP versions 7.4–8.5, MySQL and free SSL, but its free hosting does not provide SSH/command-line access or PHP mail(). A Laravel site can be deployed there only with extra manual setup: build the full Laravel project and Composer vendor dependencies locally, upload the full project, and use .htaccess rules to route requests into Laravel's /public folder because the web root cannot be changed. Follow InfinityFree's current Laravel guide before attempting this. The root PHP edition is the straightforward free-hosting test build. The laravel-source folder in this ZIP is a source starter only, not a vendor-complete Laravel application; it must be merged into a fresh Laravel 12 project and built locally before it can run. For the least-friction Laravel trial, Render currently offers free Docker-based Laravel web services, but the service spins down after 15 minutes idle and the free Postgres database expires after 30 days. Use free hosting for demo/testing, not as a production uptime promise.

BEFORE GOING LIVE — VERIFY THESE CLIENT DETAILS
The supplied profile and licence contain different contact/address details:
- Profile: pandurang.sawant@omkarfiresafety.com; address PIN 411062.
- Government licence: omkarsafety15@gmail.com; address PIN 412114.
This draft uses the profile email for the website enquiry link and the government licence address wording (without PIN) in the contact section. Confirm the preferred current public email, full PIN code and registered address with the client before publishing. Phone numbers are taken from both documents.

CLAIMS / CONTENT CAUTION
- The government Form N licence supplied states Class D for Fire Fighting and Sprinkler System and Class D for Detection and Fire Suppression System, valid 21-10-2025 through 20-10-2027. The site links to the original document.
- Client logos are taken from the supplied company profile. Confirm permission and current relationship before publication; logo display is not worded as an endorsement.
- The training photos and founder photograph are extracted from the supplied profile. Confirm image permissions and preferred crops with the client.
- No fabricated testimonials, project metrics, certifications or response-time promises have been added.
