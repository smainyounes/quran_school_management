<x-layout.document title="Privacy policy" language="en">
    <x-slot:other><a class="quiet" href="{{ route('privacy') }}">العربية</a></x-slot:other>
    <h1 class="font-sans! font-bold! text-4xl sm:text-5xl leading-tight!">Privacy policy</h1>
    <p class="text-mute mt-2">Last updated: {{ $updated }} (day/month/year)</p>
    <p class="mt-6">This page explains how the Quran club <bdi>«{{ $club->name }}»</bdi> handles the data of the people who use its platform, on the website and in the phone app <bdi>«النادي القرآني»</bdi>. The club is responsible for this data. The platform was developed for it by Smain Younes.</p>

    <h2>Data we keep</h2>
    <ul>
        <li><b>About a student:</b> first and last name, gender, date of birth, registration number, circle and level, the guardian's phone number if given, attendance, parts of the Quran memorised, surahs recited, and the teacher's remarks.</li>
        <li><b>About teachers and administrators:</b> name, e-mail address, phone number and speciality if given, and the reports they recorded.</li>
        <li><b>When signing in:</b> the password, stored in a form nobody can read, and the IP address and browser type, to protect the account.</li>
    </ul>
    <p class="mt-3">Student data is entered by the club's administration. The platform does not ask for your location, photos, contacts, camera or microphone. It has no advertising and no tracking tools.</p>

    <h2>Why we use it</h2>
    <p>To record attendance, follow memorisation, contact the guardian when needed, and protect accounts. We use it for nothing else.</p>

    <h2>Who can see it</h2>
    <ul>
        <li>A student sees only their own data.</li>
        <li>A teacher sees only the students of their own circles.</li>
        <li>The administration sees all of the club's data.</li>
        <li>The hosting company stores the data on the club's behalf, and the developer has access only for maintenance.</li>
    </ul>
    <p class="mt-3">We do not sell the data or give it to anyone else, unless the law requires it.</p>

    <h2>Children's data</h2>
    <p>Many of our students are children. The club registers a child with the knowledge and consent of their guardian, and a child cannot create an account alone. The guardian may see the child's data, or ask for it to be corrected or deleted, at any time.</p>

    <h2>What is kept on your device</h2>
    <p>We use only the cookies needed to sign in and to protect forms. A teacher's device keeps an attendance report that has not been sent yet, so that it is not lost; it is replaced after saving.</p>

    <h2>How we protect it</h2>
    <p>The connection is encrypted (HTTPS), passwords are stored in an unreadable form, each account has limited permissions, and sign-in is blocked for a while after repeated wrong attempts.</p>

    <h2>How long we keep it</h2>
    <p>We keep the data of students and teachers while they are with the club. When an account is deleted, its data is removed from the platform immediately. Notifications are deleted after 30 days. A copy may remain in backups until newer ones replace them.</p>

    <h2 id="delete">Requesting deletion of an account and its data</h2>
    <p><b>Inside the platform:</b> open your account at the top of the page, choose <bdi>«حذف الحساب»</bdi> (delete account) and confirm with your password.</p>
    <p><b>Without signing in:</b> any user, or a student's guardian, can ask the club:</p>
    <ol class="list-decimal ps-6">
        <li>Contact the club in one of the ways listed below.</li>
        <li>Give the full name, and the registration number for a student account.</li>
        <li>We confirm your identity, then delete the account.</li>
    </ol>
    <p class="mt-3">In both cases we carry out the request within 30 days at most.</p>
    <p class="mt-3">Deleting a student account deletes the personal data, the attendance and memorisation record, and the teachers' remarks. Deleting a teacher account deletes the personal data; the reports of their circles remain, without their name.</p>

    <h2>Contact us</h2>
    <p>For any question about privacy, or to see, correct or delete your data:</p>
    @include('privacy.contact', ['email' => 'E-mail', 'phone' => 'Phone', 'visit' => 'In person'])

    <h2>Changes to this policy</h2>
    <p>If we change this policy, we publish the new text on this page with its date.</p>
</x-layout.document>
