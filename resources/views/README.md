resources/
│   ├── css/app.css
│   ├── js/app.js
│   └── views/
│       ├── layouts/                            (Breeze) app.blade.php, guest.blade.php, navigation.blade.php
│       ├── components/                         (Breeze) botones, inputs, modales…
│       │   └── slot-picker.blade.php           (nuevo) cuadrícula de franjas
│       ├── auth/                               (Breeze)
│       ├── profile/                            (Breeze)
│       ├── pages/                              (nuevo)
│       │   ├── home.blade.php
│       │   ├── donar.blade.php
│       │   └── contacto.blade.php
│       ├── reservations/                       (nuevo)
│       │   ├── create.blade.php                elegir día y franja
│       │   ├── index.blade.php                 Mis reservas
│       │   └── edit.blade.php
│       └── admin/                              (nuevo)
│           ├── dashboard.blade.php
│           ├── reservations/
│           │   ├── index.blade.php
│           │   ├── create.blade.php
│           │   └── edit.blade.php
│           └── users/
│               └── index.blade.php