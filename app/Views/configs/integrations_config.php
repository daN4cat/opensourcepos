<div id="config_wrapper">
    <fieldset id="config_info">
        <div id="required_fields_message"><?= lang('Common.fields_required_message') ?></div>
        <div id="integrations_header"><?= lang('Config.integrations_configuration') ?></div>

        <?= view('configs/integration_mailchimp_config') ?>
        <hr>
        <?= view('configs/integration_shopify_config') ?>
    </fieldset>
</div>
