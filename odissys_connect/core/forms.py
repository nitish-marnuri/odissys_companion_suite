from django import forms

from core.models import User


class SignUpForm(forms.ModelForm):
    class Meta:
        model = User
        fields = ['first_name', 'last_name', 'email']

    # automatically mark as active in the view, this shouldn't be set by the user
    # active = models.BooleanField(default=True)
