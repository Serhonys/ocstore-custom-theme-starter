<?php
class ControllerExtensionThemeMytheme extends Controller {
    private $error = array();

    public function index() {
        $this->load->language('extension/theme/mytheme');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('setting/setting');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
            $this->model_setting_setting->editSetting('theme_mytheme', $this->request->post, $this->request->get['store_id']);

            $this->session->data['success'] = $this->language->get('text_success');

            $this->response->redirect($this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=theme', true));
        }

        // ... остальная логика как в default.php (скопируйте и замените default на mytheme)
        // Для полноценного примера скопируйте admin/controller/extension/theme/default.php
        // и замените все "default" на "mytheme", класс на ControllerExtensionThemeMytheme
    }

    protected function validate() {
        if (!$this->user->hasPermission('modify', 'extension/theme/mytheme')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }
        return !$this->error;
    }
}
