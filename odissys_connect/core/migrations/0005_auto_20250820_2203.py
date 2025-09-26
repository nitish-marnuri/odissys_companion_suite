from django.db import migrations, models


def forwards_func(apps, schema_editor):
    # Get historical models from migration state
    UserProfile = apps.get_model("core", "UserProfile")
    Role = apps.get_model("admin_panel", "Role")

    # For each profile, map old role string to Role object
    for profile in UserProfile.objects.all():
        old_role_name = profile.role  # current CharField value
        try:
            role_obj = Role.objects.get(name=old_role_name)
            profile.role_fk_id = role_obj.id  # assign to new ForeignKey field using _id for historical model
        except Role.DoesNotExist:
            profile.role_fk_id = None  # or handle missing roles differently
        profile.save()


class Migration(migrations.Migration):

    dependencies = [
        ('core', '0004_userprofile_role_userschoolrole'),  # adjust as needed
        ('admin_panel', '0002_migrate_role_to_admin_panel'),  # make sure Role table exists
    ]

    operations = [
        # 1. Add the new ForeignKey field
        migrations.AddField(
            model_name='userprofile',
            name='role_fk',
            field=models.ForeignKey(
                to='admin_panel.Role',
                on_delete=models.SET_NULL,
                null=True,
                blank=True,
            ),
        ),
        # 2. Populate role_fk based on existing role string
        migrations.RunPython(forwards_func),
        # 3. Remove the old CharField
        migrations.RemoveField(model_name='userprofile', name='role'),
        # 4. Rename role_fk to role
        migrations.RenameField(model_name='userprofile', old_name='role_fk', new_name='role'),
    ]