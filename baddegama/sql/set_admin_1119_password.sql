-- One-time password reset for the existing Main Admin account (serviceid 1119)
-- Run this only if service ID 1119 should use the password supplied for this system.
UPDATE admin
SET password = '$2y$12$0NXD4HLBnlS.m.Zer6siD.aGCgDlpytHu/0z3PJProxDn8zw5Z0Pi',
    type = 'admin'
WHERE serviceid = '1119';
