-- Customer messages. Marketing loads this file and sends each message on its date.
INSERT INTO ospos_message_templates (name, send_on, module, page, body) VALUES
('birthday', 'daily', 'home', '', '<p>Happy birthday, {{first_name}}. Show this message in the shop for 10% off.</p>'),
('giftcard_reminder', 'every 1 December', 'giftcards', 'balance', '<p>Your gift card is still waiting.</p><p><a href="{{shop_url}}/{{module}}/{{page}}Card/{{giftcard_number}}">See what is left on it</a></p>');
