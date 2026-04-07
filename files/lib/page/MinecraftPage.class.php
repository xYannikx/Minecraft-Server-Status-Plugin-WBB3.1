<?php
require_once(WCF_DIR.'lib/page/AbstractPage.class.php');
require_once(WCF_DIR.'lib/page/util/menu/HeaderMenu.class.php');
class MinecraftPage extends AbstractPage {
    public $templateName = 'minecraftPage';
    public $mcStatus = null;
    public $mcIp = '';
    public $mcName = '';
    public $mcRecordPlayers = 0;
    public $mcRecordDate = 0;
    public function readData() {
        parent::readData();
        $this->mcIp = defined('MINECRAFT_SERVER_IP') ? MINECRAFT_SERVER_IP : 'play.deinserver.de';
        $this->mcName = defined('MINECRAFT_SERVER_NAME') ? MINECRAFT_SERVER_NAME : 'Minecraft Server';
        if (empty($this->mcIp)) $this->mcIp = 'play.deinserver.de';
        $cleanIp = trim($this->mcIp);
        $cacheFile = WCF_DIR . 'cache/minecraft_status_v14.json';

        $cache = null;
        $isStale = true;
        if (file_exists($cacheFile)) {
            $cache = @json_decode(file_get_contents($cacheFile), true);
            if (is_array($cache) && isset($cache['online']) && filemtime($cacheFile) > (time() - 60)) {
                $isStale = false;
            }
        }

        if ($isStale) {
            $url = "https://api.mcsrvstat.us/2/" . urlencode($cleanIp);
            $json = false;
            if (function_exists('curl_init')) {
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($ch, CURLOPT_TIMEOUT, 5);
                curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 WCF Minecraft Plugin');
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                $json = curl_exec($ch);
                curl_close($ch);
            }
            if (!$json) {
                $ctx = stream_context_create(array(
                    'http' => array('timeout' => 5, 'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) WCF Minecraft Plugin'),
                    'ssl' => array('verify_peer' => false, 'verify_peer_name' => false)
                ));
                $json = @file_get_contents($url, false, $ctx);
            }
            if ($json) {
                $newCache = @json_decode($json, true);
                if (is_array($newCache) && isset($newCache['online'])) {
                    $cache = $newCache; 
                    if ($cache['online'] && isset($cache['players']['online'])) {
                        $online = intval($cache['players']['online']);
                        $record = defined('MINECRAFT_RECORD_PLAYERS') ? MINECRAFT_RECORD_PLAYERS : 0;
                        if ($online > $record) {
                            $sql = "UPDATE wcf".WCF_N."_option SET optionValue = '".$online."' WHERE optionName = 'minecraft_record_players'";
                            WCF::getDB()->sendQuery($sql);
                            $sql = "UPDATE wcf".WCF_N."_option SET optionValue = '".TIME_NOW."' WHERE optionName = 'minecraft_record_date'";
                            WCF::getDB()->sendQuery($sql);
                            require_once(WCF_DIR.'lib/acp/option/Options.class.php');
                            Options::resetCache(); Options::resetFile();
                        }
                    }
                    @file_put_contents($cacheFile, json_encode($cache));
                } else {
                    if (file_exists($cacheFile)) @touch($cacheFile);
                }
            } else {
                if (is_array($cache) && file_exists($cacheFile)) {
                    @touch($cacheFile);
                } else {
                    $cache = array('online' => false);
                    @file_put_contents($cacheFile, json_encode($cache));
                }
            }
        }
        $this->mcStatus = $cache;
        $this->mcRecordPlayers = defined('MINECRAFT_RECORD_PLAYERS') ? MINECRAFT_RECORD_PLAYERS : 0;
        $this->mcRecordDate = defined('MINECRAFT_RECORD_DATE') ? MINECRAFT_RECORD_DATE : TIME_NOW;
    }
    public function assignVariables() {
        parent::assignVariables();
        $displayStatus = $this->mcStatus;
        if (is_array($displayStatus) && isset($displayStatus['motd']['html']) && is_array($displayStatus['motd']['html'])) {
            foreach ($displayStatus['motd']['html'] as $k => $line) {
                $displayStatus['motd']['html'][$k] = preg_replace('/(?: |	|&nbsp;){5,}/i', '<br />', $line);
            }
        }
        HeaderMenu::setActiveMenuItem('wcf.header.menu.minecraft');
        WCF::getTPL()->assign(array('mcStatus' => $displayStatus, 'mcIp' => $this->mcIp, 'mcName' => $this->mcName, 'mcRecordPlayers' => $this->mcRecordPlayers, 'mcRecordDate' => $this->mcRecordDate));
    }
}
?>