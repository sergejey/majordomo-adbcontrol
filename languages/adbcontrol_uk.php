<?php

$dictionary = array(
	'ADBCONTROL_TITLE' => 'Керування ADB',
	'ADBCONTROL_ADB_INSTALL_HINT' => 'Переконайтеся, що встановлено <b>adb</b> (<i>sudo apt-get install adb</i>).',
	'ADBCONTROL_RESTART_ADB' => 'Автоперезапуск сервера ADB (кожні, сек.):',
	'ADBCONTROL_DEFAULT_3600' => '(за замовчуванням 3600)',
	'ADBCONTROL_POLL_DEVICES' => 'Опитування пристроїв (кожні, сек.):',
	'ADBCONTROL_DEFAULT_5' => '(за замовчуванням 5)',
	'ADBCONTROL_LOG_ENABLED' => 'Зберігати всі операції в лог-файл:',
	'ADBCONTROL_PAGES' => 'Сторінки:',
	'ADBCONTROL_ONLINE' => 'В МЕРЕЖІ',
	'ADBCONTROL_OFFLINE' => 'НЕ В МЕРЕЖІ',
	'ADBCONTROL_RUN_SHELL' => 'Виконати shell-команду',
	'ADBCONTROL_SHELL_PLACEHOLDER' => 'Shell-команда',
	'ADBCONTROL_SEND_KEY' => 'Надіслати код клавіші',
	'ADBCONTROL_KEY_PLACEHOLDER' => 'Код клавіші',
	'ADBCONTROL_RUN_ACTIVITY' => 'Запустити activity',
	'ADBCONTROL_ACTIVITY_PLACEHOLDER' => 'Пакет/Activity',
	'ADBCONTROL_INSTALL_APK' => 'Встановити APK',
	'ADBCONTROL_OTHER' => 'Інше',
	'ADBCONTROL_GET_PROCESSES' => 'Отримати список процесів',
	'ADBCONTROL_GET_PACKAGES' => 'Отримати список пакетів',
	'ADBCONTROL_LOG_NO_DEVICES' => 'Пристрої не додані',
	'ADBCONTROL_LOG_RUNNING' => 'запущено %s',
	'ADBCONTROL_LOG_RESTARTING' => 'Перезапуск ADB...',
	'ADBCONTROL_LOG_POLLING' => 'Опитування пристроїв...',
	'ADBCONTROL_LOG_UNEXPECTED_CLOSE' => 'Несподіване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
