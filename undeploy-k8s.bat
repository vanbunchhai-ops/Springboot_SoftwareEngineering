@echo off
echo Removing Kingdom of Wonder from Kubernetes...
kubectl delete namespace kingdom-of-wonder
echo Done. MySQL PVC removed with namespace.
pause