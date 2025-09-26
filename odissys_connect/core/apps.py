from django.apps import AppConfig
"""

The apps.py file tells Django about your app, and how to set it up. 

Most Django apps work fine with the default apps.py. 

You'll only need to customise it if you have specific initialization requirements, signals to register, etc.

"""

class CoreConfig(AppConfig):
    default_auto_field = 'django.db.models.BigAutoField'
    name = 'core'

    def ready(self):
        import core.signals