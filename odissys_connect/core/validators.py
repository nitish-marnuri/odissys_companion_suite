import re
from django.core.exceptions import ValidationError
from django.utils.translation import gettext as _

# To be used in config/settings.py to add some stronger password validation, requiring anyone resetting their passwords to include at least one special character
class SpecialCharacterValidator:
    def validate(self, password, user=None):
        if not re.search(r'[\@\$\!\%\*\?\&]', password):
            raise ValidationError(
                _("Password must contain at least one special character: @ $ ! % * ? &"),
                code='password_no_special',
            )

    def get_help_text(self):
        return _("Your password must contain at least one special character: @ $ ! % * ? &")
