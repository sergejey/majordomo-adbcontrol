<?php

$dictionary = array(
	'ADBCONTROL_TITLE' => 'Управление ADB',
	'ADBCONTROL_ADB_INSTALL_HINT' => 'Убедитесь, что установлен <b>adb</b> (<i>sudo apt-get install adb</i>).',
	'ADBCONTROL_RESTART_ADB' => 'Автоперезапуск сервера ADB (каждые, сек.):',
	'ADBCONTROL_DEFAULT_3600' => '(по умолчанию 3600)',
	'ADBCONTROL_POLL_DEVICES' => 'Опрос устройств (каждые, сек.):',
	'ADBCONTROL_DEFAULT_5' => '(по умолчанию 5)',
	'ADBCONTROL_LOG_ENABLED' => 'Сохранять все операции в лог-файл:',
	'ADBCONTROL_PAGES' => 'Страницы:',
	'ADBCONTROL_ONLINE' => 'В СЕТИ',
	'ADBCONTROL_OFFLINE' => 'НЕ В СЕТИ',
	'ADBCONTROL_RUN_SHELL' => 'Выполнить shell-команду',
	'ADBCONTROL_SHELL_PLACEHOLDER' => 'Shell-команда',
	'ADBCONTROL_SEND_KEY' => 'Отправить код клавиши',
	'ADBCONTROL_KEY_PLACEHOLDER' => 'Код клавиши',
	'ADBCONTROL_RUN_ACTIVITY' => 'Запустить activity',
	'ADBCONTROL_ACTIVITY_PLACEHOLDER' => 'Пакет/Activity',
	'ADBCONTROL_INSTALL_APK' => 'Установить APK',
	'ADBCONTROL_OTHER' => 'Другое',
	'ADBCONTROL_GET_PROCESSES' => 'Получить список процессов',
	'ADBCONTROL_GET_PACKAGES' => 'Получить список пакетов',
	'ADBCONTROL_LOG_NO_DEVICES' => 'Устройства не добавлены',
	'ADBCONTROL_LOG_RUNNING' => 'запущен %s',
	'ADBCONTROL_LOG_RESTARTING' => 'Перезапуск ADB...',
	'ADBCONTROL_LOG_POLLING' => 'Опрос устройств...',
	'ADBCONTROL_LOG_UNEXPECTED_CLOSE' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
