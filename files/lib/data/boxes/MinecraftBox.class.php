<?php
// wbb imports
require_once(WBB_DIR.'lib/data/boxes/PortalBox.class.php');
require_once(WBB_DIR.'lib/data/boxes/StandardPortalBox.class.php');

class MinecraftBox extends PortalBox implements StandardPortalBox {
    public $mcStatus = null;
    public $mcIp = '';
    public $mcName = '';

    public function readData() {
        $this->mcIp = defined('MINECRAFT_SERVER_IP') ? MINECRAFT_SERVER_IP : '';
        $this->mcName = defined('MINECRAFT_SERVER_NAME') ? MINECRAFT_SERVER_NAME : 'Minecraft Server';

        if (empty($this->mcIp)) {
            $this->empty = true;
            return;
        }

        $cacheFile = WCF_DIR . 'cache/minecraft_status_v14.json';
        $cache = null;

        if (file_exists($cacheFile)) {
            $cache = @json_decode(file_get_contents($cacheFile), true);
        }

        // Portal box is NEVER empty as long as an IP is set
        if (is_array($cache)) {
            $this->mcStatus = $cache;
        } else {
            $this->mcStatus = array('online' => false);
        }
    }

    public function getTemplateName() {
        return 'minecraftBox';
    }
}
?>