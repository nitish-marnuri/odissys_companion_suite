from rest_framework.routers import DefaultRouter 
from .views import RoleViewSet, UserRequestViewSet

router = DefaultRouter()
router.register(r'roles', RoleViewSet, basename='role')
router.register(r'user-requests', UserRequestViewSet, basename='user-request')

urlpatterns = router.urls