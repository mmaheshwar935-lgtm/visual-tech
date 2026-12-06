# Visual Tech

Static website with a Google Apps Script enquiry backend.

## Live services

- Website: https://mmaheshwar935-lgtm.github.io/visual-tech/
- Enquiry backend: deployed Google Apps Script web app

GitHub Pages serves the website files. It does not execute PHP. The contact form
posts to the Apps Script web app, which validates submissions, saves them in a
Google Sheet in the script owner's Drive, and emails a notification to the
account that owns the deployment. Replies to the notification go to the
enquirer's email address.

## Backend deployment

The Apps Script project is named **Visual Tech Enquiry Backend**. Its web app
must remain deployed to execute as the project owner and accessible to anyone
so visitors can submit enquiries without signing in. The first successful
submission creates the enquiry spreadsheet in the owner's Google Drive.

The Pages workflow uses the deployed web-app URL below by default. To change it,
set the repository Actions variable `APPS_SCRIPT_WEB_APP_URL` to the new HTTPS
web-app URL and run the **Deploy static site to GitHub Pages** workflow again.

Do not put passwords, API keys, or other credentials in the website or workflow.
The backend sends mail using the Google account that owns its Apps Script
deployment; it does not need SMTP credentials.

## Legacy PHP files

The repository also contains PHP contact-form files from an earlier backend.
They are not used by the GitHub Pages website. GitHub Pages cannot run PHP.
