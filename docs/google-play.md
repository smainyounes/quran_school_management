# Publishing on Google Play

Answers that match what the platform really does. If the platform starts collecting something new, change these, the privacy policy and the form in Play Console together.

## Links

| Play Console asks for | Give |
| --- | --- |
| Privacy policy | `https://YOUR-DOMAIN/privacy/en` |
| Account deletion link | `https://YOUR-DOMAIN/privacy/en#delete` |

Before sending them, fill in the club's e-mail and phone in the settings: both pages show them.

## Test accounts for the reviewers

On the server:

```bash
php artisan db:seed --class=TestAccountsSeeder --force
```

It prints the passwords **once**. Copy them into Play Console (App content > Sign-in details). Do not write them in this repository.

- The accounts hold invented students only, in a circle the administration does not see in its pages and numbers.
- Run it again before each review so that the sessions look recent. The passwords stay the same.
- To choose the password, or if a reviewer changed it: `TEST_PASSWORD='...' php artisan db:seed --class=TestAccountsSeeder --force`
- Do not give reviewers an administrator account: it shows the data of real children.
- To remove everything: `php artisan club:remove-test-accounts`

Instructions to paste:

> The app is for the members of one Quran club. Accounts are created by the club, so there is no sign-up. The interface is in Arabic.
>
> Teacher: on the sign-in page keep the first tab (الإدارة والمعلمون), enter the e-mail and the password, and press دخول. The teacher can record attendance (الحضور), open students (الطلاب) and read reports (التقارير).
>
> Student: on the sign-in page choose the second tab (الطلاب), enter the registration number 10000001 and the password, and press دخول. The student sees their own progress.
>
> Administrator accounts are reserved for the club's management because they show the data of real children. All data in the test accounts is invented.
>
> To delete an account: press the account button at the top left, then حذف الحساب.

## Data safety form

| Question | Answer |
| --- | --- |
| Does the app collect or share user data? | Yes, it collects. It does not share. |
| Is all data encrypted in transit? | Yes. Only true if the site opens on HTTPS and redirects HTTP to it. |
| Can users request that their data be deleted? | Yes, in the app and through the link above. |
| Account creation | Accounts are created outside the app's users' control, by the club. Choose the option closest to "username and password", and still give the deletion link. |

Data types to tick. For each: collected, not shared, not processed ephemerally.

| Type | What it is here | Required? | Purpose |
| --- | --- | --- | --- |
| Personal info > Name | Students, teachers, administrators | Required | App functionality, Account management |
| Personal info > Email address | Teachers and administrators | Required | App functionality, Account management |
| Personal info > User IDs | Registration number | Required | App functionality, Account management |
| Personal info > Phone number | Guardian, teacher | Optional | App functionality |
| Personal info > Other info | Date of birth, gender | Required | App functionality |
| App activity > Other user-generated content | Attendance, memorisation, surahs, remarks | Required | App functionality |

Leave everything else unticked: location, financial info, health, messages, photos, audio, files, calendar, contacts, browsing history, diagnostics, device IDs. The IP address is kept with the session to protect the account. Play has no separate box for it; the privacy policy mentions it.

The hosting company stores the data on the club's behalf. Play calls that a service provider and does not count it as sharing.

## Other declarations

| Section | Answer |
| --- | --- |
| Ads | No ads |
| Target audience | The real ages of the students. If that includes under 13, the Families policy applies: no ads, no analytics or advertising SDK in the app. |
| Content rating | Education or reference. No violence, no sale, no chat between users, no location sharing. |
| Government app, financial features, health | No |
| Category | Education |

## Connecting the app to the site

For a Trusted Web Activity, Android checks `https://YOUR-DOMAIN/.well-known/assetlinks.json`. Set these in `.env` on the server, then run `php artisan optimize`:

```
ANDROID_PACKAGE=com.example.app
ANDROID_FINGERPRINTS=AA:BB:...,CC:DD:...
```

Put two SHA-256 fingerprints, separated by a comma: the **app signing key** (Play Console, in the app signing page) and your **upload key**. With only the upload key, the app downloaded from Play shows the browser's address bar.

The app must start at `/login` and target the Android version Play asks for (API 36 for new apps since 31 August 2026).

## Before sending for review

1. The club's e-mail and phone are in the settings.
2. `/privacy/en` opens without signing in.
3. Both test accounts sign in on a phone.
4. The default password of `admin@gmail.com` was changed.
5. Screenshots show invented names only.
6. The club gave its written permission to publish its site as an app.
