from django.contrib import admin

# Register your models here.
from django.contrib import admin
from .models import User

@admin.register(User)
class UserAdmin(admin.ModelAdmin):
    list_display = ['first_name', 'last_name', 'email', 'role', 'active']
    list_filter = ['role', 'active']
    search_fields = ['email', 'first_name', 'last_name']
