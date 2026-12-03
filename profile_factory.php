<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Profile_model::class, function (Faker\Generator $faker) {
    $profiles = [
        [
            'name' => 'Passcode Policy',
            'payload' => 'com.apple.mobiledevice.passwordpolicy',
            'display' => 'Passcode',
            'desc' => 'Requires a passcode on the device',
            'org' => 'Example IT',
        ],
        [
            'name' => 'Wi-Fi Configuration',
            'payload' => 'com.apple.wifi.managed',
            'display' => 'Wi-Fi',
            'desc' => 'Configures managed Wi-Fi networks',
            'org' => 'Example IT',
        ],
        [
            'name' => 'FileVault Settings',
            'payload' => 'com.apple.MCX.FileVault2',
            'display' => 'FileVault',
            'desc' => 'Enforces FileVault disk encryption',
            'org' => 'Example IT',
        ],
        [
            'name' => 'Restrictions',
            'payload' => 'com.apple.applicationaccess',
            'display' => 'Restrictions',
            'desc' => 'Restricts selected system features',
            'org' => 'Example MDM',
        ],
        [
            'name' => 'Certificate Payload',
            'payload' => 'com.apple.security.pkcs1',
            'display' => 'Certificate',
            'desc' => 'Installs a trusted root certificate',
            'org' => 'Example CA',
        ],
    ];
    $p = $faker->randomElement($profiles);
    $uuid = $faker->uuid();
    $userScoped = $faker->boolean(30);

    return [
        'profile_uuid' => $uuid,
        'profile_name' => $p['name'],
        'profile_removal_allowed' => $faker->randomElement(['Yes', 'No']),
        'payload_name' => $p['payload'],
        'payload_display' => $p['display'],
        'payload_data' => json_encode(['PayloadType' => $p['payload'], 'PayloadEnabled' => true]),
        'timestamp' => $faker->dateTimeBetween('-90 days')->format('U'),
        'profile_install_date' => $faker->dateTimeBetween('-1 year')->format('U'),
        'profile_organization' => $p['org'],
        'profile_verification_state' => $faker->randomElement(['Verified', 'Verified', 'Verified', 'Unverified']),
        'user' => $userScoped ? 'demo' : '',
        'profile_description' => $p['desc'],
        'profile_method' => $faker->randomElement(['MDM', 'Manual', 'MDM']),
        'profile_id' => $p['payload'] . '.' . substr($uuid, 0, 8),
    ];
});
