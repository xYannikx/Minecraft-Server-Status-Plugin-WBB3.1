{include file='header'}
<div class="mainHeadline">
    <img src="{@RELATIVE_WCF_DIR}icon/optionsL.png" alt="" />
    <div class="headlineContainer">
        <h2>{lang}wcf.acp.menu.link.content.minecraft.settings{/lang}</h2>
        <p>{lang}wcf.acp.option.category.minecraft.hidden{/lang}</p>
    </div>
</div>

{if $success|isset}
    <p class="success">{lang}wcf.global.success.edit{/lang}</p>    
{/if}

<form method="post" action="index.php?form=MinecraftSettings">
    <div class="border content">
        <div class="container-1">
            <fieldset>
                <legend>{lang}wcf.acp.menu.link.content.minecraft.settings{/lang}</legend>
                <div class="formElement">
                    <div class="formFieldLabel"><label for="enable">{lang}wcf.acp.option.minecraft_server_enable{/lang}</label></div>
                    <div class="formField"><input type="checkbox" id="enable" name="enable" value="1" {if $enable}checked="checked"{/if} /></div>
                </div>
                <div class="formElement">
                    <div class="formFieldLabel"><label for="name">{lang}wcf.acp.option.minecraft_server_name{/lang}</label></div>
                    <div class="formField"><input type="text" class="inputText" id="name" name="name" value="{$name}" /></div>
                </div>
                <div class="formElement">
                    <div class="formFieldLabel"><label for="ip">{lang}wcf.acp.option.minecraft_server_ip{/lang}</label></div>
                    <div class="formField"><input type="text" class="inputText" id="ip" name="ip" value="{$ip}" /></div>
                </div>
            </fieldset>
        </div>
    </div>
    <div class="formSubmit">
        <input type="submit" accesskey="s" value="{lang}wcf.global.button.submit{/lang}" />
        <input type="reset" accesskey="r" value="{lang}wcf.global.button.reset{/lang}" />
        <input type="hidden" name="packageID" value="{@PACKAGE_ID}" />
        {@SID_INPUT_TAG}
    </div>
</form>
{include file='footer'}