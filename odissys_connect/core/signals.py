from django.db.models.signals import post_save
from django.db.models.signals import post_migrate
from django.db import connection
from django.dispatch import receiver
from django.contrib.auth import get_user_model
from core.models import UserProfile

User = get_user_model()

@receiver(post_save, sender=User)
def create_or_update_user_profile(sender, instance, created, **kwargs):
    if created:
        UserProfile.objects.create(user=instance)
    else:
        instance.profile.save()


@receiver(post_migrate)
def truncate_users_and_related_tables(sender, **kwargs):
    tables = [
        'core_userschoolrole',
        'core_userprofile',
        'auth_user',
    ]

    with connection.cursor() as cursor:
        # Disable foreign key checks temporarily
        cursor.execute('SET FOREIGN_KEY_CHECKS = 0;')
        for table in tables:
            cursor.execute(f'TRUNCATE TABLE `{table}`;')
        cursor.execute('SET FOREIGN_KEY_CHECKS = 1;')