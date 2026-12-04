# GlobeTrek Adventures verification

The supplied edition was checked against Windows PHP 8.2.12, MariaDB 10.4.32 and Node.js 24. The database used disposable, fictional records.

| Check | Expected result | Observed |
| --- | --- | --- |
| Source syntax | PHP and JavaScript parse successfully | Passed, 12 PHP files and 6 JavaScript files |
| Public pages | Home, login, packages, resorts, transport, guides and contact load | Passed, seven HTTP 200 responses |
| Service endpoint | Service data route responds from the local configuration | Passed, HTTP 200 |
| Customer registration and sign-in | Create a local account and authenticate | Passed, both responses reported success and the database recorded the account and sign-in |
| Enquiry and booking handlers | A valid request creates each record | Passed, both responses reported success and the database contained one record of each kind |
| Admin and staff dashboard entry | Authenticate using separate local test accounts and open the corresponding role dashboard | Both passed, with HTTP 200 and dashboard markup |
| Admin and staff data changes | Exercise management actions in both role dashboards | Not executed |
| Browser form-to-backend integration | Submit each exposed form using the public pages and verify the resulting record | Not executed for every form. The request handlers above were tested directly. |
