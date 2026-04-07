<?php
require_once(WCF_DIR.'lib/form/AbstractForm.class.php');
require_once(WCF_DIR.'lib/util/StringUtil.class.php');
class MinecraftSettingsForm extends AbstractForm {
    public $templateName = 'minecraftSettings';
    public $activeMenuItem = 'wcf.acp.menu.link.content.minecraft.settings';
    public $neededPermissions = 'admin.board.canEditBoard';
    public $enable = 1;
    public $ip = '';
    public $name = 'Minecraft Server';
    public function readParameters() {
        parent::readParameters();
        if (defined('MINECRAFT_SERVER_ENABLE')) $this->enable = MINECRAFT_SERVER_ENABLE;
        if (defined('MINECRAFT_SERVER_IP')) $this->ip = MINECRAFT_SERVER_IP;
        if (defined('MINECRAFT_SERVER_NAME')) $this->name = MINECRAFT_SERVER_NAME;
    }
    public function readFormParameters() {
        parent::readFormParameters();
        if (isset($_POST['enable'])) $this->enable = intval($_POST['enable']); else $this->enable = 0;
        if (isset($_POST['name'])) $this->name = StringUtil::trim($_POST['name']);
        if (isset($_POST['ip'])) {
            $this->ip = preg_replace('/\s+/', '', StringUtil::trim($_POST['ip']));
        }
    }
    public function save() {
        parent::save();
        $sql = "UPDATE wcf".WCF_N."_option SET optionValue = '".$this->enable."' WHERE optionName = 'minecraft_server_enable'";
        WCF::getDB()->sendQuery($sql);
        $sql = "UPDATE wcf".WCF_N."_option SET optionValue = '".escapeString($this->ip)."' WHERE optionName = 'minecraft_server_ip'";
        WCF::getDB()->sendQuery($sql);
        $sql = "UPDATE wcf".WCF_N."_option SET optionValue = '".escapeString($this->name)."' WHERE optionName = 'minecraft_server_name'";
        WCF::getDB()->sendQuery($sql);

        require_once(WCF_DIR.'lib/acp/option/Options.class.php');
        Options::resetCache(); 
        Options::resetFile();

        @unlink(WCF_DIR . 'cache/minecraft_status_v14.json');

        $this->saved(); 
        WCF::getTPL()->assign('success', true);
    }
    public function assignVariables() {
        parent::assignVariables();
        WCF::getTPL()->assign(array('enable' => $this->enable, 'ip' => $this->ip, 'name' => $this->name));
    }
}
?>