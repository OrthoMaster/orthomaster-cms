import { NodeIO } from '@gltf-transform/core';
import { ALL_EXTENSIONS } from '@gltf-transform/extensions';
import draco3d from 'draco3dgltf';
const io = new NodeIO().registerExtensions(ALL_EXTENSIONS).registerDependencies({ 'draco3d.decoder': await draco3d.createDecoderModule() });
for (const m of process.argv.slice(2)) {
  const doc = await io.read(`/home/claude/za-models/${m}.glb`);
  for (const ext of doc.getRoot().listExtensionsUsed()) if (ext.extensionName === 'KHR_draco_mesh_compression') ext.dispose();
  await io.write(`/home/claude/za-models/${m}.plain.glb`, doc);
  console.log(m, doc.getRoot().listMeshes().length, 'meshes');
}
