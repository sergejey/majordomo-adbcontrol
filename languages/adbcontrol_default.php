<?php

$dictionary = array(
	'ADBCONTROL_TITLE' => 'ADB control',
	'ADBCONTROL_ADB_INSTALL_HINT' => 'Make sure you have <b>adb</b> installed (<i>sudo apt-get install adb</i>).',
	'ADBCONTROL_RESTART_ADB' => 'Auto-restart ADB server (every seconds):',
	'ADBCONTROL_DEFAULT_3600' => '(3600 by default)',
	'ADBCONTROL_POLL_DEVICES' => 'Poll devices (every seconds):',
	'ADBCONTROL_DEFAULT_5' => '(5 by default)',
	'ADBCONTROL_LOG_ENABLED' => 'Save all operations to log-file:',
	'ADBCONTROL_PAGES' => 'Pages:',
	'ADBCONTROL_ONLINE' => 'ONLINE',
	'ADBCONTROL_OFFLINE' => 'OFFLINE',
	'ADBCONTROL_RUN_SHELL' => 'Run shell command',
	'ADBCONTROL_SHELL_PLACEHOLDER' => 'Shell command',
	'ADBCONTROL_SEND_KEY' => 'Send key-code',
	'ADBCONTROL_KEY_PLACEHOLDER' => 'Key code',
	'ADBCONTROL_RUN_ACTIVITY' => 'Run activity',
	'ADBCONTROL_ACTIVITY_PLACEHOLDER' => 'Package/Activity',
	'ADBCONTROL_INSTALL_APK' => 'Install APK',
	'ADBCONTROL_OTHER' => 'Other',
	'ADBCONTROL_GET_PROCESSES' => 'Get list of processes',
	'ADBCONTROL_GET_PACKAGES' => 'Get list of packages',
	'ADBCONTROL_LOG_NO_DEVICES' => 'No devices added',
	'ADBCONTROL_LOG_RUNNING' => 'running %s',
	'ADBCONTROL_LOG_RESTARTING' => 'Restarting ADB...',
	'ADBCONTROL_LOG_POLLING' => 'Polling devices...',
	'ADBCONTROL_LOG_UNEXPECTED_CLOSE' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
